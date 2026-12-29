<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_is_hashed(): void
    {
        $u = User::factory()->create(['password' => bcrypt('secret123')]);
        $this->assertNotEquals('secret123', $u->password);
        $this->assertTrue(password_verify('secret123', $u->password));
    }

    public function test_private_route_requires_auth(): void
    {
        $this->get('/pasien')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_role_authorization_enforced(): void
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $this->actingAs($doctor)->get('/dokter')->assertStatus(403);
    }

    public function test_login_form_has_csrf(): void
    {
        $this->get('/login')->assertStatus(200)->assertSee('_token', false);
    }
}
