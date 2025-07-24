<?php

namespace App\Mail;

use App\Models\Request;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SAPRequestor extends Mailable
{
    use Queueable, SerializesModels;

    public $request;
    public $status;

    /**
     * Create a new message instance.
     */
    public function __construct(Request $request, $status)
    {
        $this->request = $request;
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match ($this->status) {
            'approved' => 'SAP Access Request Approved',
            'rejected' => 'SAP Access Request Rejected',
            'created' => 'SAP Access Request Submitted',
            default => 'SAP Access Request Update',
        };
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'Mail.SAPRequestor',
            with: [
                'request' => $this->request,
                'status' => $this->status,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
