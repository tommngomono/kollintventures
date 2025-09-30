<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class AdminCommunication extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $emailContent;
    public $senderName;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, $subject, $emailContent, $senderName)
    {
        $this->user = $user;
        $this->subject = $subject;
        $this->emailContent = $emailContent;
        $this->senderName = $senderName;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from(config('mail.from.address'), 'Kollint Ventures')
                    ->subject($this->subject)
                    ->view('emails.admin-communication', [
                        'user' => $this->user,
                        'subject' => $this->subject,
                        'emailBody' => $this->emailContent,
                        'sender_name' => $this->senderName,
                    ]);
    }
}
