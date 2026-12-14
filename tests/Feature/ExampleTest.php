<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portfolio_returns_a_successful_response(): void
    {
        $this->seedPortfolio();

        $this->get('/')->assertOk()->assertSee('Building Digital Solutions');
    }

    public function test_contact_message_can_be_submitted(): void
    {
        $this->seedPortfolio();

        $this->post('/contact', [
            'name' => 'Test Sender',
            'email' => 'sender@example.com',
            'subject' => 'Project inquiry',
            'message' => 'I would like to discuss a project.',
        ])->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['email' => 'sender@example.com']);
    }

    public function test_admin_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_seeded_admin_can_log_in(): void
    {
        $this->seedPortfolio();

        $this->post('/login', [
            'email' => 'bihmary966@gmail.com',
            'password' => 'TestPassword123!',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk()->assertSee('Dashboard');
    }

    public function test_admin_can_upload_cv_pdf(): void
    {
        $this->seedPortfolio();
        Storage::fake('public');

        $this->actingAs(User::first())->put('/admin/profile', [
            'brand' => 'MaryDev',
            'full_name' => 'MANYI-JI BIH FRU',
            'headline' => 'Software Developer | Customer Support Specialist | Copywriter',
            'location' => 'Bamenda, Cameroon',
            'email' => 'bihmary966@gmail.com',
            'phone' => '+237 670 791 391',
            'whatsapp' => '+237670791391',
            'linkedin' => 'https://linkedin.com/in/mary-bih',
            'github' => '',
            'hero_title' => 'Building Digital Solutions. Creating Better Experiences.',
            'hero_intro' => 'A concise professional introduction.',
            'about' => 'A concise professional biography.',
            'cv_file' => UploadedFile::fake()->create('cv.pdf', 20, 'application/pdf'),
        ])->assertRedirect();

        $path = Setting::getValue('cv_path');
        $this->assertNotEmpty($path);
        Storage::disk('public')->assertExists($path);
    }

    private function seedPortfolio(): void
    {
        config(['portfolio.admin_password' => 'TestPassword123!']);
        $this->seed();
    }
}
