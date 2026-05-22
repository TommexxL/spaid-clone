<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\AvailableTimeslot;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $timeslot = AvailableTimeslot::factory()->create();

        return [
            'patient_id' => Patient::factory(),
            'doctor_id' => $timeslot->doctor_id,
            'available_timeslot_id' => $timeslot->id,
            'status' => 'booked',
        ];
    }
}
