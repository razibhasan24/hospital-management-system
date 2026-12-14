<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class DoctorFactory extends Factory
{
    public function definition(): array { return ['name' => 'Dr. '.fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'qualification' => 'MBBS, MD',
            'specialization' => fake()->randomElement(['Cardiology','General Medicine','Orthopedics','Pediatrics','Gynecology']),
            'consultation_fee' => fake()->numberBetween(500,2000),
            'is_active' => true,]; }
}
