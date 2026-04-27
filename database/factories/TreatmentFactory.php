<?php

namespace Database\Factories;

use App\Models\Treatment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Treatment>
 */
class TreatmentFactory extends Factory
{
    protected $model = Treatment::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->randomElement([
                'Dental',
                'ENT',
                'Orthopedic',
                'Cardiology',
                'Neurology',
                'Dermatology',
                'Physiotherapy',
                'Pediatrics',
                'Ophthalmology',
                'General Checkup',
            ]),
            'duration' => fake()->randomElement([10, 15, 20, 30, 45, 60, 90, 120]),
            'price' => fake()->randomFloat(2, 20, 200),
        ];
    }
}