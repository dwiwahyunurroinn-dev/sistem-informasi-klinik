<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_doctors(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson('/api/doctors');
        $response->assertStatus(200);
    }

    public function test_api_returns_404_for_missing_doctor(): void
    {
        $user = User::factory()->create();
        $response = $this->actingAs($user)->getJson('/api/doctors/99999');
        $response->assertStatus(404);
    }
}
