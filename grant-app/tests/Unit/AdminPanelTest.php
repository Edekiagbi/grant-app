<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Application;
use App\Models\Grant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_admin_can_view_applications_dashboard()
    {
        // Create admin user
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create test applications
        $grant = Grant::factory()->create();
        Application::factory()->count(5)->create(['grant_id' => $grant->id]);
        
        $response = $this->actingAs($admin)->get('/admin/applications');
        
        $response->assertStatus(200);
        $response->assertSee('Applications Management');
    }

    public function test_admin_can_view_application_details()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = Application::factory()->create();
        
        $response = $this->actingAs($admin)->get("/admin/applications/{$application->id}");
        
        $response->assertStatus(200);
        $response->assertSee("Application #{$application->id}");
    }

    public function test_admin_can_start_review()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = Application::factory()->create(['status' => 'submitted']);
        
        $response = $this->actingAs($admin)->post("/admin/applications/{$application->id}/start-review");
        
        $response->assertRedirect();
        $this->assertEquals('under_review', $application->fresh()->status);
        $this->assertEquals(50, $application->fresh()->progress);
    }

    public function test_admin_can_approve_application()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = Application::factory()->create(['status' => 'under_review']);
        
        $response = $this->actingAs($admin)->post("/admin/applications/{$application->id}/approve", [
            'notes' => 'Great application!'
        ]);
        
        $response->assertRedirect();
        $this->assertEquals('approved', $application->fresh()->status);
        $this->assertEquals(100, $application->fresh()->progress);
    }

    public function test_admin_can_reject_application()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $application = Application::factory()->create(['status' => 'under_review']);
        
        $response = $this->actingAs($admin)->post("/admin/applications/{$application->id}/reject", [
            'reason' => 'Insufficient documentation.'
        ]);
        
        $response->assertRedirect();
        $this->assertEquals('rejected', $application->fresh()->status);
        $this->assertEquals(0, $application->fresh()->progress);
        $this->assertEquals('Insufficient documentation.', $application->fresh()->review_notes);
    }

    public function test_applicant_cannot_access_admin_panel()
    {
        $applicant = User::factory()->create(['role' => 'applicant']);
        
        $response = $this->actingAs($applicant)->get('/admin/applications');
        
        $response->assertStatus(403);
    }

    public function test_admin_can_filter_applications_by_status()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create applications with different statuses
        Application::factory()->create(['status' => 'submitted']);
        Application::factory()->create(['status' => 'under_review']);
        Application::factory()->create(['status' => 'approved']);
        
        $response = $this->actingAs($admin)->get('/admin/applications?status=submitted');
        
        $response->assertStatus(200);
        $response->assertSee('Submitted');
    }

    public function test_admin_dashboard_shows_correct_stats()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        // Create test applications
        Application::factory()->create(['status' => 'submitted']);
        Application::factory()->create(['status' => 'under_review']);
        Application::factory()->create(['status' => 'approved']);
        Application::factory()->create(['status' => 'rejected']);
        
        $response = $this->actingAs($admin)->get('/admin/applications/dashboard');
        
        $response->assertStatus(200);
        $response->assertSee('Total Applications');
        $response->assertSee('4'); // Total count
        $response->assertSee('1'); // Each status count
    }
}