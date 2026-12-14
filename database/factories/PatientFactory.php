<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
class PatientFactory extends Factory
{
    public function definition(): array { return ['patient_id' => 'PT-'.fake()->unique()->numberBetween(10000,99999),
            'name' => fake()->name(),
            'gender' => fake()->randomElement(['Male','Female']),
            'date_of_birth' => fake()->date(),
            'blood_group' => fake()->randomElement(['A+','B+','O+','AB+']),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->safeEmail(),
            'address' => fake()->address(),
            'status' => 'Active',]; }
}
