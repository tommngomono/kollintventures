<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentActionRequired extends Mailable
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
        $subject = 'Document Signature Required - ' . $this->emailData['company']->name;

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.document-action-required')
                    ->with([
                        'document' => $this->emailData['document'],
                        'company' => $this->emailData['company'],
                        'entrepreneur' => $this->emailData['entrepreneur'],
                        'investor' => $this->emailData['investor'],
                    ]);
    }
}
