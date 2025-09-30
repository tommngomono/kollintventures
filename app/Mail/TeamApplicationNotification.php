<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TeamApplicationNotification extends Mailable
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
        $subject = 'New Team Application - ' . $this->emailData['company']->name;

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.team-application-notification')
                    ->with([
                        'applicant' => $this->emailData['applicant'],
                        'company' => $this->emailData['company'],
                        'application' => $this->emailData['application'],
                    ]);
    }
}
