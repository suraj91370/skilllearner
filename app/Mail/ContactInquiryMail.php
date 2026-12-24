<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactInquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public string $senderName,
        public string $senderEmail,
        public ?string $senderPhone = null,
        public ?string $inquirySubject = null,
        public string $messageBody = '',
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $topic = trim((string) ($this->inquirySubject ?? ''));
        $subjectLine = $topic !== ''
            ? "New Contact Inquiry: {$topic} | Skilllearner"
            : 'New Contact Inquiry | Skilllearner';

        return new Envelope(
            replyTo: [new Address($this->senderEmail, $this->senderName)],
            subject: $subjectLine,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $topic = trim((string) ($this->inquirySubject ?? ''));
        $subjectLine = $topic !== ''
            ? "New Contact Inquiry: {$topic} | Skilllearner"
            : 'New Contact Inquiry | Skilllearner';

        return new Content(
            view: 'emails.contact-inquiry',
            with: [
                'userName' => 'Support Team',
                'senderName' => $this->senderName,
                'senderEmail' => $this->senderEmail,
                'senderPhone' => $this->senderPhone,
                'inquirySubject' => $topic !== '' ? $topic : 'General Inquiry',
                'messageBody' => $this->messageBody,
                'subject' => $subjectLine,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
