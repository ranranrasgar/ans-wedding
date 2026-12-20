<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\NotificationHub;
use Illuminate\Console\Command;

/**
 * Mengirim pengingat otomatis lewat scheduler tiap jam:
 *  1. Booking belum bayar DP mendekati batas hangus otomatis (unpaid_expiry_hours) -> customer.
 *  2. Pernikahan terkonfirmasi H-7 dan H-1 -> customer & vendor (idempoten lewat kolom timestamp).
 */
class SendWeddingReminders extends Command
{
    protected $signature = 'notifications:send-reminders';

    protected $description = 'Kirim pengingat DP hampir kedaluwarsa serta pengingat H-7 & H-1 pernikahan';

    public function handle(NotificationHub $hub): int
    {
        $expiryHours = max(1, (int) config('booking.unpaid_expiry_hours'));
        $leadHours = max(1, (int) floor($expiryHours / 4));
        $cutoffStart = now()->subHours($expiryHours - $leadHours);
        $cutoffExpired = now()->subHours($expiryHours);

        $unpaidSent = 0;
        /** @var \Illuminate\Support\LazyCollection<int, Booking> $unpaidBookings */
        $unpaidBookings = Booking::with(['user', 'vendor'])
            ->where('status', 'pending_payment')
            ->where('paid_amount', 0)
            ->whereNull('unpaid_reminder_sent_at')
            ->where('created_at', '<=', $cutoffStart)
            ->where('created_at', '>', $cutoffExpired)
            ->whereDate('wedding_date', '>', now()->toDateString())
            ->lazyById(100);

        foreach ($unpaidBookings as $booking) {
            $secondsLeft = max(3600, now()->diffInSeconds($booking->created_at->copy()->addHours($expiryHours), false));
            $hoursLeft = (int) ceil($secondsLeft / 3600);
            $hub->unpaidBookingReminder($booking, $hoursLeft);
            $booking->update(['unpaid_reminder_sent_at' => now()]);
            $unpaidSent++;
        }

        $h7Sent = $this->sendDayCountdown($hub, 7, 'h7_reminder_sent_at');
        $h1Sent = $this->sendDayCountdown($hub, 1, 'h1_reminder_sent_at');

        $this->info("Pengingat DP: {$unpaidSent}, H-7: {$h7Sent}, H-1: {$h1Sent}.");

        return self::SUCCESS;
    }

    private function sendDayCountdown(NotificationHub $hub, int $daysBefore, string $column): int
    {
        $targetDate = now()->addDays($daysBefore)->toDateString();
        $count = 0;

        /** @var \Illuminate\Support\LazyCollection<int, Booking> $bookings */
        $bookings = Booking::with(['user', 'vendor.user'])
            ->whereIn('status', ['confirmed', 'in_preparation'])
            ->whereNull($column)
            ->whereDate('wedding_date', $targetDate)
            ->lazyById(100);

        foreach ($bookings as $booking) {
            $hub->weddingCountdownReminder($booking, $daysBefore);
            $booking->update([$column => now()]);
            $count++;
        }

        return $count;
    }
}
