<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\PlatformNotification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Chat customer ↔ Ans Wedding Support dan customer ↔ vendor.
 * Satu controller untuk tiga sisi; sisi pembaca ditentukan oleh route default "scope":
 * customer (/pesan), vendor (/mitra/pesan), admin (/admin/pesan, hanya percakapan support).
 */
class ChatController extends Controller
{
    public function index(Request $request)
    {
        return $this->page($request, null);
    }

    public function show(Request $request, string $id)
    {
        return $this->page($request, $this->find($request, $id));
    }

    /** Customer memulai (atau membuka kembali) percakapan dengan support atau vendor. */
    public function start(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['support', 'vendor'])],
            'vendor_id' => ['nullable', 'required_if:type,vendor', 'uuid'],
            'booking_id' => ['nullable', 'uuid'],
        ]);

        $user = $request->user();
        $vendorId = $data['type'] === 'vendor' ? Vendor::where('status', 'active')->findOrFail($data['vendor_id'])->id : null;
        abort_if($vendorId && $user->vendor?->id === $vendorId, 422, 'Tidak bisa mengirim pesan ke vendor Anda sendiri.');

        $booking = ! empty($data['booking_id'])
            ? Booking::where('user_id', $user->id)->find($data['booking_id'])
            : null;

        $conversation = Conversation::firstOrCreate(
            ['type' => $data['type'], 'customer_id' => $user->id, 'vendor_id' => $vendorId],
            ['booking_id' => $booking?->id, 'last_message_at' => now()],
        );
        if ($booking && ! $conversation->booking_id) {
            $conversation->update(['booking_id' => $booking->id]);
        }

        return redirect()->route('chat.show', $conversation->id);
    }

    public function send(Request $request, string $id)
    {
        $conversation = $this->find($request, $id);
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']]);
        $role = $this->scope($request);

        $previous = $conversation->messages()->where('sender_role', $role)->latest()->first();
        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id, 'sender_role' => $role, 'body' => trim($data['body']),
        ]);
        $conversation->update(['last_message_at' => now()]);

        // Beri tahu penerima, tapi tidak untuk setiap pesan beruntun (jeda 10 menit).
        if (! $previous || $previous->created_at->lt(now()->subMinutes(10))) {
            $this->notifyRecipient($conversation, $message);
        }

        return $request->expectsJson()
            ? response()->json(['message' => $message->load('sender')->toChatArray()])
            : redirect()->route($this->routeName($request, 'show'), $conversation->id);
    }

    /** Pesan baru sejak timestamp tertentu (polling), sekaligus menandai pesan lawan bicara sudah dibaca. */
    public function poll(Request $request, string $id)
    {
        $conversation = $this->find($request, $id);
        $after = (int) $request->query('after', 0);
        $this->markRead($conversation, $this->scope($request));

        $messages = $conversation->messages()->with('sender')
            ->when($after, fn ($q) => $q->where('created_at', '>', \Carbon\Carbon::createFromTimestampMs($after)))
            ->get()->map->toChatArray();

        return response()->json(['messages' => $messages]);
    }

    private function page(Request $request, ?Conversation $active)
    {
        $scope = $this->scope($request);
        $conversations = $this->baseQuery($request)->with(['customer', 'vendor', 'latestMessage'])
            ->orderByDesc('last_message_at')->get();

        if ($active) {
            $this->markRead($active, $scope);
            $active->load(['messages.sender', 'booking', 'customer', 'vendor']);
        }

        return view('chat.index', [
            'scope' => $scope,
            'layout' => $scope === 'admin' ? 'layouts.admin' : 'layouts.main',
            'conversations' => $conversations,
            'active' => $active,
            'routes' => [
                'index' => $this->routeName($request, 'index'),
                'show' => $this->routeName($request, 'show'),
                'send' => $this->routeName($request, 'send'),
                'poll' => $this->routeName($request, 'poll'),
            ],
            'vendor' => $scope === 'vendor' ? $request->user()->vendor : null,
        ]);
    }

    private function find(Request $request, string $id): Conversation
    {
        return $this->baseQuery($request)->whereKey($id)->firstOrFail();
    }

    private function baseQuery(Request $request): Builder
    {
        $user = $request->user();

        return match ($this->scope($request)) {
            'vendor' => Conversation::where('type', 'vendor')->where('vendor_id', $user->vendor?->id ?? '-'),
            'admin' => Conversation::where('type', 'support'),
            default => Conversation::where('customer_id', $user->id),
        };
    }

    private function scope(Request $request): string
    {
        return $request->route('scope') ?? 'customer';
    }

    private function routeName(Request $request, string $action): string
    {
        return ['customer' => 'chat.', 'vendor' => 'mitra.chat.', 'admin' => 'admin.chat.'][$this->scope($request)] . $action;
    }

    private function markRead(Conversation $conversation, string $role): void
    {
        $conversation->messages()->where('sender_role', '!=', $role)->whereNull('read_at')->update(['read_at' => now()]);
    }

    private function notifyRecipient(Conversation $conversation, Message $message): void
    {
        $conversation->loadMissing(['customer', 'vendor.user']);
        $preview = \Illuminate\Support\Str::limit($message->body, 140);
        $from = $message->sender_role === 'admin' ? 'Ans Wedding Support'
            : ($message->sender_role === 'vendor' ? ($conversation->vendor?->name ?? 'Vendor') : ($conversation->customer?->full_name ?? 'Customer'));

        [$recipients, $url] = match ($message->sender_role) {
            'customer' => $conversation->type === 'support'
                ? [User::where('status', 'active')->whereHas('roles', fn ($q) => $q->where('name', 'admin'))->get(), route('admin.chat.show', $conversation->id)]
                : [collect([$conversation->vendor?->user])->filter(), route('mitra.chat.show', $conversation->id)],
            default => [collect([$conversation->customer])->filter(), route('chat.show', $conversation->id)],
        };

        foreach ($recipients as $recipient) {
            $recipient->notifyNow(new PlatformNotification('chat.message', 'Pesan baru dari ' . $from, $preview, $url, 'chat',
                ['event_key' => 'chat.message', 'action_label' => 'Balas', 'conversation_id' => $conversation->id]));
        }
    }
}
