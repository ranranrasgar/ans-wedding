<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Services\NotificationHub;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Audit log pengiriman Email SMTP & WhatsApp Gateway serta kontrol kirim ulang / uji koneksi. */
class NotificationLogController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'channel' => ['nullable', Rule::in(array_keys(NotificationLog::CHANNEL_LABELS))],
            'status' => ['nullable', Rule::in(array_keys(NotificationLog::STATUS_LABELS))],
        ]);

        $logs = NotificationLog::with('user')
            ->when($filters['channel'] ?? null, fn ($q, $c) => $q->where('channel', $c))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('recipient', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhere('event_key', 'like', "%{$term}%")))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = NotificationLog::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.settings.notifications', [
            'logs' => $logs,
            'filters' => $filters,
            'counts' => [
                'sent' => (int) ($counts['sent'] ?? 0),
                'queued' => (int) ($counts['queued'] ?? 0),
                'failed' => (int) ($counts['failed'] ?? 0),
                'skipped' => (int) ($counts['skipped'] ?? 0),
            ],
            'channels' => NotificationLog::CHANNEL_LABELS,
            'statuses' => NotificationLog::STATUS_LABELS,
        ]);
    }

    public function retry(string $id, NotificationHub $hub): RedirectResponse
    {
        $log = NotificationLog::findOrFail($id);

        if (! in_array($log->channel, ['email', 'whatsapp'], true)) {
            return back()->with('error', 'Saluran notifikasi ini tidak dapat dikirim ulang.');
        }

        $hub->retryLog($log);

        return back()->with('status', 'Notifikasi ke "' . ($log->recipient ?: '-') . '" dimasukkan kembali ke antrean pengiriman.');
    }

    public function test(Request $request, NotificationHub $hub): RedirectResponse
    {
        $data = $request->validate([
            'channel' => ['required', Rule::in(['email', 'whatsapp'])],
            'recipient' => ['required', 'string', 'max:255'],
        ]);

        if ($data['channel'] === 'email' && ! filter_var($data['recipient'], FILTER_VALIDATE_EMAIL)) {
            return back()->with('error', 'Masukkan alamat email tujuan yang valid untuk tes kirim.');
        }

        $log = $hub->sendTest($data['channel'], trim($data['recipient']), $request->user());

        return match ($log->status) {
            'sent' => back()->with('status', 'Tes kirim ' . strtoupper($log->channel) . ' ke "' . $log->recipient . '" BERHASIL terkirim!'),
            'skipped' => back()->with('error', 'Tes kirim dilewati: ' . ($log->error_message ?: 'Periksa pengaturan gateway & nomor tujuan.')),
            default => back()->with('error', 'Tes kirim gagal: ' . ($log->error_message ?: 'Periksa konfigurasi server.')),
        };
    }
}
