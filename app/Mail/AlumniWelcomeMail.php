<?php

namespace App\Mail;

use App\Models\AlumniRegistration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class AlumniWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public AlumniRegistration $alumni;

    public function __construct(AlumniRegistration $alumni)
    {
        $this->alumni = $alumni;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Welcome to PGI Alumni – Registration Confirmed!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.alumni-welcome',
            with: [
                'alumni' => $this->alumni,
                'profile' => $this->alumni->profile,
                'regType' => $this->alumni->registrationType,
                'totalPaid' => $this->alumni->payments->sum('amount'),
                'membershipId' => $this->alumni->membership_id ?? 'PGIA-' . str_pad($this->alumni->id, 5, '0', STR_PAD_LEFT),
            ]
        );
    }

    public function attachments(): array
    {
        $attachments = [];

        // ✅ Alumni Membership Card Image attach karo
        $cardPath = storage_path('app/public/alumni-cards/' . $this->alumni->id . '.png');
        if (file_exists($cardPath)) {
            $attachments[] = Attachment::fromStorageDisk('public', 'alumni-cards/' . $this->alumni->id . '.png');
        }

        // ✅ Fallback: default card image
        $defaultCard = public_path('assets/img/alumni-membership-card.png');
        if (empty($attachments) && file_exists($defaultCard)) {
            $attachments[] = Attachment::fromPath($defaultCard)->as('PGI_Alumni_Membership_Card.png')->withMime('image/png');
        }

        return $attachments;
    }
}
