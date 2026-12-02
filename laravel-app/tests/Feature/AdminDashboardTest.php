<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Feedback;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(string $email = 'admin@ramprince.test', string $password = 'SecretPass123!'): Admin
    {
        return Admin::create([
            'name' => 'Admin Penguji',
            'email' => $email,
            'password' => Hash::make($password),
        ]);
    }

    public function test_guest_cannot_access_admin_pages_or_moderation_endpoints(): void
    {
        $fb = Feedback::create([
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'type' => Feedback::TYPE_MASUKAN,
            'message' => 'Prediksi sangat akurat.',
            'status' => Feedback::STATUS_PENDING,
        ]);

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/feedbacks')->assertRedirect('/admin/login');
        $this->get("/admin/feedbacks/{$fb->id}")->assertRedirect('/admin/login');
        $this->get('/admin/testimonials')->assertRedirect('/admin/login');
        $this->get('/admin/profile')->assertRedirect('/admin/login');

        $this->patch("/admin/feedbacks/{$fb->id}/approve")->assertRedirect('/admin/login');
        $this->patch("/admin/feedbacks/{$fb->id}/reject")->assertRedirect('/admin/login');
        $this->delete("/admin/feedbacks/{$fb->id}")->assertRedirect('/admin/login');
        $this->patch("/admin/testimonials/{$fb->id}/hide")->assertRedirect('/admin/login');
    }

    public function test_admin_login_validation_and_rate_limiting(): void
    {
        $this->createAdmin();

        // Wrong password
        $this->post('/admin/login', [
            'email' => 'admin@ramprince.test',
            'password' => 'WrongPass!',
        ])->assertSessionHasErrors('email');

        // Unregistered email
        $this->post('/admin/login', [
            'email' => 'unknown@ramprince.test',
            'password' => 'SecretPass123!',
        ])->assertSessionHasErrors('email');

        // Trigger rate limit (5 attempts total on same email+ip)
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', [
                'email' => 'admin@ramprince.test',
                'password' => 'WrongPass!',
            ]);
        }

        $res = $this->post('/admin/login', [
            'email' => 'admin@ramprince.test',
            'password' => 'WrongPass!',
        ]);
        $res->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
    }

    public function test_admin_can_login_access_dashboard_and_logout_safely(): void
    {
        $admin = $this->createAdmin();

        $response = $this->post('/admin/login', [
            'email' => 'admin@ramprince.test',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('Dashboard Overview');

        $logout = $this->post('/admin/logout');
        $logout->assertRedirect('/admin/login');
        $this->assertGuest('admin');

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_public_feedback_submission_and_moderation_lifecycle(): void
    {
        $admin = $this->createAdmin();

        // 1. Visitor submits feedback
        $submit = $this->postJson('/feedback', [
            'name' => 'Siti Aminah',
            'email' => 'siti.rahasia@example.com',
            'topic' => 'masukan',
            'message' => 'Kalkulator RAM sangat membantu cek harga wajar DDR5.',
        ]);

        $submit->assertStatus(201)->assertJson(['success' => true]);

        $this->assertDatabaseHas('feedbacks', [
            'name' => 'Siti Aminah',
            'email' => 'siti.rahasia@example.com',
            'type' => 'masukan',
            'status' => 'pending',
        ]);

        $fb = Feedback::firstOrFail();

        // 2. Pending feedback MUST NOT appear on public homepage
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Belum Ada Testimoni')
            ->assertDontSee('Siti Aminah')
            ->assertDontSee('siti.rahasia@example.com');

        // 3. Admin views detail & approves
        $this->actingAs($admin, 'admin')
            ->get("/admin/feedbacks/{$fb->id}")
            ->assertStatus(200)
            ->assertSee('Siti Aminah');

        $this->actingAs($admin, 'admin')
            ->patch("/admin/feedbacks/{$fb->id}/approve")
            ->assertRedirect();

        $this->assertDatabaseHas('feedbacks', [
            'id' => $fb->id,
            'status' => 'approved',
            'reviewed_by' => $admin->id,
        ]);

        // 4. Approved masukan appears on homepage WITHOUT exposing email
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Siti Aminah')
            ->assertSee('Kalkulator RAM sangat membantu cek harga wajar DDR5.')
            ->assertDontSee('siti.rahasia@example.com');

        // 5. Admin hides testimonial -> disappears from homepage without deletion
        $this->actingAs($admin, 'admin')
            ->patch("/admin/testimonials/{$fb->id}/hide")
            ->assertRedirect();

        $this->assertDatabaseHas('feedbacks', [
            'id' => $fb->id,
            'status' => 'rejected',
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Siti Aminah');
    }

    public function test_approved_sapa_kami_message_never_appears_as_public_testimonial(): void
    {
        $admin = $this->createAdmin();

        $sapa = Feedback::create([
            'name' => 'Pengirim Sapa',
            'email' => 'sapa@example.com',
            'type' => Feedback::TYPE_SAPA,
            'message' => 'Halo tim RAM Prince, sukses selalu!',
            'status' => Feedback::STATUS_PENDING,
        ]);

        $this->actingAs($admin, 'admin')
            ->patch("/admin/feedbacks/{$sapa->id}/approve")
            ->assertRedirect();

        $this->get('/')
            ->assertStatus(200)
            ->assertDontSee('Pengirim Sapa')
            ->assertDontSee('Halo tim RAM Prince, sukses selalu!');
    }
}
