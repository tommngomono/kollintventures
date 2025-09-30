<?php

namespace App\Mail;

use App\Models\Investment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class FundingNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $investment;
    public $isForEntrepreneur;

    /**
     * Create a new message instance.
     */
    public function __construct(Investment $investment, bool $isForEntrepreneur = false)
    {
        $this->investment = $investment;
        $this->isForEntrepreneur = $isForEntrepreneur;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->isForEntrepreneur 
            ? 'Great News! Your Project Has Been Funded - Kollint Ventures'
            : 'Investment Confirmation - Kollint Ventures';

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $view = $this->isForEntrepreneur 
            ? 'emails.funding-notification-entrepreneur'
            : 'emails.funding-notification-investor';

        return new Content(
            view: $view,
            with: [
                'investment' => $this->investment,
                'investor' => $this->investment->investor,
                'company' => $this->investment->company,
                'entrepreneur' => $this->investment->company->founder,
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
