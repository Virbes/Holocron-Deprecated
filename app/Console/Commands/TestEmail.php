<?php

namespace App\Console\Commands;

use App\Mail\VerifyEmail;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email sending functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        
        // Find or create a test user
        $user = User::where('email', $email)->first();
        
        if (!$user) {
            $this->error("User with email {$email} not found.");
            return 1;
        }

        // Generate verification token
        $token = $user->generateEmailVerificationToken();

        try {
            Mail::to($user->email)->send(new VerifyEmail($user, $token));
            $this->info("Test email sent successfully to {$email}");
            $this->info("Verification URL: " . route('verification.verify') . '?token=' . $token);
        } catch (\Exception $e) {
            $this->error("Failed to send email: " . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
