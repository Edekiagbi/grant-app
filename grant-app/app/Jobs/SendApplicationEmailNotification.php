<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ApplicationSubmitted;
use App\Mail\ApplicationUnderReview;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationRejected;
use App\Mail\NewApplicationForAdmin;
use App\Models\Application;

class SendApplicationEmailNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $application;
    public $type;
    public $recipientEmail;
    public $tries = 3;
    public $backoff = [60, 300, 900]; // 1 minute, 5 minutes, 15 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(Application $application, string $type, ?string $recipientEmail = null)
    {
        $this->application = $application;
        $this->type = $type;
        $this->recipientEmail = $recipientEmail;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $recipientEmail = $this->recipientEmail ?? $this->application->user->email;

        switch ($this->type) {
            case 'submitted':
                Mail::to($recipientEmail)->send(new ApplicationSubmitted($this->application));
                break;
            case 'under_review':
                Mail::to($recipientEmail)->send(new ApplicationUnderReview($this->application));
                break;
            case 'approved':
                Mail::to($recipientEmail)->send(new ApplicationApproved($this->application));
                break;
            case 'rejected':
                Mail::to($recipientEmail)->send(new ApplicationRejected($this->application));
                break;
            case 'new_for_admin':
                Mail::to($recipientEmail)->send(new NewApplicationForAdmin($this->application));
                break;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        // Log the failure
        Log::error('Failed to send application email notification', [
            'application_id' => $this->application->id,
            'type' => $this->type,
            'recipient' => $this->recipientEmail,
            'error' => $exception->getMessage(),
        ]);
    }
}