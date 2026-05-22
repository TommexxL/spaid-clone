<?php

namespace Database\Factories;

use App\Models\AvailableTimeslot;
use App\Models\Doctor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvailableTimeslot>
 */
class AvailableTimeslotFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('+1 day', '+21 days')->setTime(fake()->numberBetween(8, 16), 0);

        return [
            'doctor_id' => Doctor::factory(),
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+50 minutes'),
            'is_available' => true,
        ];
    }
}
