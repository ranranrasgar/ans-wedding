<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Notifikasi In-App standar yang tersimpan di tabel database notifications. */
class PlatformNotification extends Notification
{
    public function __construct(
        public string $eventKey,
        public string $title,
        public string $message,
        public ?string $actionUrl = null,
        public string $icon = 'notifications',
        public array $meta = [],
    ) {
    }

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'event_key' => $this->eventKey,
            'title' => $this->title,
            'message' => $this->message,
            'action_url' => $this->actionUrl,
            'icon' => $this->icon,
            'meta' => $this->meta,
        ];
    }
}
