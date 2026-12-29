<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = \App\Models\Patient::class;

    public function definition(): array
    {
        return [
            'medical_record_number' => 'RM' . fake()->unique()->numerify('####'),
            'name'          => fake()->name(),
            'gender'        => fake()->randomElement(['L', 'P']),
            'birth_date'    => fake()->date(),
            'address'       => fake()->address(),
            'phone'         => fake()->phoneNumber(),
        ];
    }
}
