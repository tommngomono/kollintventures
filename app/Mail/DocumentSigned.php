<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DocumentSigned extends Mailable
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
        $subject = isset($this->emailData['completed']) && $this->emailData['completed'] 
            ? 'Document Fully Signed - ' . $this->emailData['company']->name
            : 'Document Signed by ' . ucfirst($this->emailData['signer_type']) . ' - ' . $this->emailData['company']->name;

        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($subject)
                    ->view('emails.document-signed')
                    ->with([
                        'document' => $this->emailData['document'],
                        'company' => $this->emailData['company'],
                        'signer' => $this->emailData['signer'],
                        'signer_type' => $this->emailData['signer_type'],
                        'completed' => $this->emailData['completed'] ?? false,
                    ]);
    }
}
