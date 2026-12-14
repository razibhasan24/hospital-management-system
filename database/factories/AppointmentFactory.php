<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class AppointmentFactory extends Factory
{
    public function definition(): array { return ['appointment_date' => now()->toDateString(),
            'appointment_time' => '10:00',
            'token' => 'APT-'.fake()->unique()->numberBetween(1000,9999),
            'status' => 'Scheduled',
            'consultation_fee' => 800,]; }
}
