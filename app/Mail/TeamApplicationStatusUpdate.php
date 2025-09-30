<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TeamApplicationStatusUpdate extends Mailable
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
        $subject = match($this->emailData['status']) {
            'accepted' => 'Congratulations! Your Team Application Has Been Accepted - ' . $this->emailData['company']->name,
            'rejected' => 'Team Application Update - ' . $this->emailData['company']->name,
            default => 'Team Application Status Update - ' . $this->emailData['company']->name
        };

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.team-application-status-update')
                    ->with([
                        'applicant' => $this->emailData['applicant'],
                        'company' => $this->emailData['company'],
                        'application' => $this->emailData['application'],
                        'status' => $this->emailData['status'],
                        'message' => $this->emailData['message'],
                    ]);
    }
}
