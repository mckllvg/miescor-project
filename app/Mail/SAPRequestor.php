<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SAPRequestor extends Mailable
{
    use Queueable, SerializesModels;

       public $SAPRecord;

    public function __construct($SAPRecord)
    {
        $this->SAPRecord = $SAPRecord;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'SAP Request Notification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.SAPRequestor',
            with: [
                'SAPRecord' => $this->SAPRecord,]
        );
    }
    
    public function attachments(): array
    {
        return [];
    }
}
