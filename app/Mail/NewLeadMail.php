<?php

namespace App\Mail;

use App\Filament\Resources\Leads\LeadResource;
use App\Models\Lead;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewLeadMail extends Mailable
{
    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nueva consulta: ' . $this->lead->name . ($this->lead->company ? ' (' . $this->lead->company . ')' : ''),
            replyTo: [new Address($this->lead->email, $this->lead->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-lead', with: [
            'adminUrl' => LeadResource::getUrl('edit', ['record' => $this->lead], panel: 'admin'),
        ]);
    }
}
