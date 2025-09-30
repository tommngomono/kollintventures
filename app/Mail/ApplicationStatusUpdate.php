<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdate extends Mailable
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
            'approved' => 'Congratulations! Your Application Has Been Approved',
            'rejected' => 'Application Status Update',
            'pending' => 'Application Under Review',
            default => 'Application Status Update'
        };

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.application-status-update')
                    ->with([
                        'user' => $this->emailData['user'],
                        'application' => $this->emailData['application'],
                        'status' => $this->emailData['status'],
                        'feedback' => $this->emailData['feedback'],
                        'company_stage' => $this->emailData['company_stage'],
                    ]);
    }
}
