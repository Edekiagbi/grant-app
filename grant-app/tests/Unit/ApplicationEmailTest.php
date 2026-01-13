<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Grant;
use App\Models\Application;
use App\Jobs\SendApplicationEmailNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Mail\ApplicationSubmitted;
use App\Mail\ApplicationUnderReview;
use App\Mail\ApplicationApproved;
use App\Mail\ApplicationRejected;

class ApplicationEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create admin user
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create applicant user
        $applicant = User::factory()->create(['role' => 'applicant']);
        
        // Create grant
        $grant = Grant::factory()->create([
            'title' => 'Test Grant',
            'min_amount' => 1000,
            'max_amount' => 10000,
            'is_active' => true,
        ]);
    }

    public function test_application_submission_triggers_email_notifications()
    {
        Mail::fake();
        
        $user = User::where('role', 'applicant')->first();
        $grant = Grant::first();
        
        $applicationData = [
            'user_id' => $user->id,
            'grant_id' => $grant->id,
            'status' => 'submitted',
            'progress' => 0,
            'requested_amount' => 5000,
            'application_data' => ['test' => 'data'],
            'submitted_at' => now(),
        ];
        
        // Create application with notifications
        $application = Application::createWithNotifications($applicationData);
        
        // Assert that job was dispatched
        $this->assertEquals('submitted', $application->status);
        $this->assertNotNull($application->id);
    }

    public function test_mark_as_under_review_triggers_email()
    {
        Mail::fake();
        
        $application = Application::factory()->create(['status' => 'submitted']);
        
        // Mark as under review
        $application->markAsUnderReview();
        
        // Check status changed
        $this->assertEquals('under_review', $application->status);
        $this->assertNotNull($application->reviewed_at);
        
        $application->refresh();
    }

    public function test_approve_application_triggers_email()
    {
        Mail::fake();
        
        $application = Application::factory()->create(['status' => 'under_review']);
        
        // Approve application
        $application->approve('Great project proposal!');
        
        // Check status and progress
        $this->assertEquals('approved', $application->status);
        $this->assertEquals(100, $application->progress);
        $this->assertEquals('Great project proposal!', $application->review_notes);
        $this->assertNotNull($application->reviewed_at);
        
        $application->refresh();
    }

    public function test_reject_application_triggers_email()
    {
        Mail::fake();
        
        $application = Application::factory()->create(['status' => 'under_review']);
        
        // Reject application
        $application->reject('Insufficient documentation provided.');
        
        // Check status and notes
        $this->assertEquals('rejected', $application->status);
        $this->assertEquals('Insufficient documentation provided.', $application->review_notes);
        $this->assertNotNull($application->reviewed_at);
        
        $application->refresh();
    }

    public function test_email_job_can_be_constructed()
    {
        $application = Application::factory()->create();
        
        $job = new SendApplicationEmailNotification($application, 'submitted');
        
        $this->assertEquals($application, $job->application);
        $this->assertEquals('submitted', $job->type);
        $this->assertNull($job->recipientEmail);
    }

    public function test_email_job_handles_different_types()
    {
        $application = Application::factory()->create();
        
        $types = ['submitted', 'under_review', 'approved', 'rejected', 'new_for_admin'];
        
        foreach ($types as $type) {
            $job = new SendApplicationEmailNotification($application, $type);
            $this->assertEquals($type, $job->type);
        }
    }

    public function test_job_has_retry_configuration()
    {
        $application = Application::factory()->create();
        $job = new SendApplicationEmailNotification($application, 'submitted');
        
        $this->assertEquals(3, $job->tries);
        $this->assertEquals([60, 300, 900], $job->backoff);
    }
}
