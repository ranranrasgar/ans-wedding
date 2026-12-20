<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Butuh cron "* * * * * php artisan schedule:run" di server (atau "php artisan schedule:work" saat lokal).
Schedule::command('bookings:expire-unpaid')->hourly()->withoutOverlapping();
Schedule::command('notifications:send-reminders')->hourly()->withoutOverlapping();
