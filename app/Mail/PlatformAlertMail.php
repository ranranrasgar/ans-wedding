<?php

namespace App\Mail;

use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PlatformAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $siteName;

    public function __construct(
        public string $alertTitle,
        public string $alertMessage,
        public ?string $actionUrl = null,
        public string $actionLabel = 'Buka Detail',
    ) {
        $this->siteName = Setting::value('site_name', 'Ans Wedding') ?: 'Ans Wedding';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "[{$this->siteName}] {$this->alertTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.platform-alert',
        );
    }
}
