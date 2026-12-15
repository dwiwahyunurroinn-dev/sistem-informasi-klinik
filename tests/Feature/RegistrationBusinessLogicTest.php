<?php

namespace Tests\Feature;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationBusinessLogicTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::create([
            'name' => 'Admin Testing',
            'email' => 'admin-testing@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $this->actingAs($user);
    }

    private function createPatient(): Patient
    {
        return Patient::create([
            'medical_record_number' => 'RM-' . uniqid(),
            'name' => 'Pasien Testing',
            'gender' => 'L',
            'birth_date' => '2000-01-01',
            'address' => 'Kudus',
            'phone' => '081234567890',
        ]);
    }

    private function createDoctor(bool $active = true): Doctor
    {
        return Doctor::create([
            'doctor_code' => 'DOK-' . uniqid(),
            'name' => 'Dokter Testing',
            'specialization' => 'Umum',
            'phone' => '081234567890',
            'is_active' => $active,
        ]);
    }

    private function registrationData(
        Patient $patient,
        Doctor $doctor
    ): array {
        return [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'registration_date' => now()->toDateString(),
            'complaint' => 'Pemeriksaan testing',
        ];
    }

    public function test_registration_creates_queue_in_one_transaction(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $response = $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseCount('registrations', 1);
        $this->assertDatabaseCount('queues', 1);

        $registration = Registration::first();
        $queue = Queue::first();

        $this->assertEquals('waiting', $registration->status);
        $this->assertEquals($registration->id, $queue->registration_id);
        $this->assertEquals(1, $queue->queue_number);
        $this->assertEquals('waiting', $queue->status);
    }

    public function test_queue_numbers_increase_for_new_registrations(): void
    {
        $doctor = $this->createDoctor();

        $patientOne = $this->createPatient();
        $patientTwo = $this->createPatient();

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patientOne, $doctor)
        );

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patientTwo, $doctor)
        );

        $this->assertDatabaseHas('queues', [
            'queue_number' => 1,
        ]);

        $this->assertDatabaseHas('queues', [
            'queue_number' => 2,
        ]);

        $this->assertDatabaseCount('queues', 2);
    }

    public function test_inactive_doctor_cannot_be_used_for_registration(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor(false);

        $response = $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $response->assertSessionHasErrors('doctor_id');

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('queues', 0);
    }

    public function test_registration_can_move_from_waiting_to_in_progress(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $registration = Registration::first();

        $response = $this->patch(
            route('pendaftaran.start', $registration)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'in_progress',
        ]);

        $this->assertDatabaseHas('queues', [
            'registration_id' => $registration->id,
            'status' => 'in_progress',
        ]);
    }

    public function test_registration_can_move_from_in_progress_to_completed(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $registration = Registration::first();

        $this->patch(route('pendaftaran.start', $registration));

        $response = $this->patch(
            route('pendaftaran.complete', $registration)
        );

        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('queues', [
            'registration_id' => $registration->id,
            'status' => 'completed',
        ]);
    }

    public function test_completed_registration_cannot_be_started_again(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $registration = Registration::first();

        $this->patch(route('pendaftaran.start', $registration));
        $this->patch(route('pendaftaran.complete', $registration));

        $response = $this->patch(
            route('pendaftaran.start', $registration)
        );

        $response->assertSessionHasErrors();

        $this->assertDatabaseHas('registrations', [
            'id' => $registration->id,
            'status' => 'completed',
        ]);
    }

    public function test_registration_is_rolled_back_when_queue_creation_fails(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        Queue::creating(function () {
            throw new \RuntimeException('Simulasi kegagalan pembuatan antrean.');
        });

        $this->post(
            route('pendaftaran.store'),
            $this->registrationData($patient, $doctor)
        );

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('queues', 0);
    }
}
