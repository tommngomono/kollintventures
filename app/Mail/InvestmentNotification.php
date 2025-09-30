<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvestmentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $emailData;

    /**
     * Create a new message instance.
     */
    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = match($this->emailData['type']) {
            'new_investment' => 'New Investment Received - ' . $this->emailData['company']->name,
            'investment_confirmation' => 'Investment Confirmation - ' . $this->emailData['company']->name,
            default => 'Investment Notification'
        };

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.investment-notification')
                    ->with([
                        'investor' => $this->emailData['investor'],
                        'company' => $this->emailData['company'],
                        'investment' => $this->emailData['investment'],
                        'type' => $this->emailData['type'],
                    ]);
    }
}
