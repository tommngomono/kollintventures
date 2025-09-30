<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\VerifyEmail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email configuration by sending a test email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        $this->info("Testing email configuration...");
        $this->info("Sending test email to: {$email}");
        
        try {
            // Create a dummy user for testing
            $testUser = new User([
                'name' => 'Test User',
                'email' => $email,
            ]);
            
            $verificationUrl = 'https://example.com/verify-test';
            
            Mail::to($email)->send(new VerifyEmail($testUser, $verificationUrl));
            
            $this->info("✅ Email sent successfully!");
            $this->info("Check the inbox for: {$email}");
            
        } catch (\Exception $e) {
            $this->error("❌ Failed to send email:");
            $this->error($e->getMessage());
            
            $this->info("\nTroubleshooting tips:");
            $this->info("1. Check your .env file for correct MAIL_* settings");
            $this->info("2. Ensure MAIL_MAILER is set (smtp, sendmail, etc.)");
            $this->info("3. Verify MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD");
            $this->info("4. Check if your email provider allows SMTP connections");
        }
    }
}
