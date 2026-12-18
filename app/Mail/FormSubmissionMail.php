<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FormSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param  array<string, mixed>  $fields
     * @param  array<int, string>  $attachmentPaths
     */
    public function __construct(
        public string $formTitle,
        public string $emailSubject,
        public array $fields,
        public ?string $replyToEmail = null,
        public ?string $replyToName = null,
        public array $attachmentPaths = [],
        public ?string $submittedAt = null,
        public ?string $formSource = null,
    ) {
        $this->submittedAt ??= now()->format('d M Y, h:i A');
        $this->formSource ??= $this->formTitle;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $replyTo = [];
        if (filled($this->replyToEmail)) {
            $replyTo[] = new Address($this->replyToEmail, $this->replyToName ?? $this->replyToEmail);
        }

        return new Envelope(
            subject: $this->emailSubject,
            replyTo: $replyTo,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.form-submission',
            with: [
                'formTitle' => $this->formTitle,
                'formSource' => $this->formSource,
                'fields' => $this->fields,
                'submittedAt' => $this->submittedAt,
                'replyToEmail' => $this->replyToEmail,
                'attachmentCount' => count(array_filter($this->attachmentPaths, fn ($path): bool => filled($path))),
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
        $attachments = [];

        foreach ($this->attachmentPaths as $path) {
            if (filled($path) && Storage::disk('public')->exists($path)) {
                $attachments[] = Attachment::fromStorageDisk('public', $path);
            }
        }

        return $attachments;
    }

    /**
     * Send this form notification to the configured admissions inbox without failing the HTTP request on transport errors.
     */
    public function sendToAdmissions(): void
    {
        $recipient = (string) config('mail.to_address', 'admissions.advaita@gmail.com');

        try {
            Mail::to($recipient)->send($this);
        } catch (\Throwable $e) {
            Log::error('Failed to send form submission email.', [
                'form_title' => $this->formTitle,
                'recipient' => $recipient,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
