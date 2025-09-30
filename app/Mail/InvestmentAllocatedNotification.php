<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvestmentAllocatedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $investment;
    public $investor;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->investment = $data['investment'];
        $this->investor = $data['investor'];
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Investment Has Been Allocated - Kollint Ventures',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.investment-allocated',
            with: [
                'investment' => $this->investment,
                'investor' => $this->investor,
                'totalAllocated' => $this->investment->allocations->sum('allocated_amount'),
                'companiesCount' => $this->investment->allocations->count(),
            ]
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
