<?php
namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_page_can_be_opened(): void
    {
        $user = User::factory()->create(['role' => 'registration']);
        $this->actingAs($user)->get('/pasien')->assertStatus(200);
    }

    public function test_patient_can_be_stored_with_valid_data(): void
    {
        $user = User::factory()->create(['role' => 'registration']);
        $this->actingAs($user)->post('/pasien', [
            'medical_record_number' => 'RM0001',
            'name'          => 'Ahmad',
            'gender'        => 'L',
            'birth_date'    => '1990-01-01',
            'address'       => 'Jl. Contoh',
            'phone'         => '08123456789',
        ])->assertRedirect('/pasien');

        $this->assertDatabaseHas('patients', [
            'medical_record_number' => 'RM0001',
            'name' => 'Ahmad',
        ]);
    }

    public function test_patient_name_is_required(): void
    {
        $user = User::factory()->create(['role' => 'registration']);
        $this->actingAs($user)
            ->post('/pasien', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_doctor_cannot_open_doctor_management(): void
    {
        $user = User::factory()->create(['role' => 'doctor']);
        $this->actingAs($user)->get('/dokter')->assertStatus(403);
    }

    public function test_patient_factory_works(): void
    {
        Patient::factory()->count(3)->create();
        $this->assertDatabaseCount('patients', 3);
    }
}
