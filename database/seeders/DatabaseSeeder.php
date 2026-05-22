<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AvailableTimeslot;
use App\Models\Doctor;
use App\Models\DoctorSickness;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        $doctorPlans = [
            ['Dr. Ada Bloom', 'ada.doctor@example.com', ['adhd', 'anxiety']],
            ['Dr. Noah Reed', 'noah.doctor@example.com', ['autism']],
            ['Dr. Mira Stone', 'mira.doctor@example.com', ['adhd', 'autism', 'anxiety']],
        ];

        foreach ($doctorPlans as $index => [$name, $email, $sicknesses]) {
            $doctor = Doctor::factory()->create([
                'user_id' => User::factory()->doctor()->create([
                    'name' => $name,
                    'email' => $email,
                ])->id,
                'bio' => 'Experienced psychologist with a calm, practical approach to care.',
            ]);

            foreach ($sicknesses as $sickness) {
                DoctorSickness::create([
                    'doctor_id' => $doctor->id,
                    'sickness' => $sickness,
                ]);
            }

            foreach (range(1, 5) as $day) {
                AvailableTimeslot::factory()->create([
                    'doctor_id' => $doctor->id,
                    'starts_at' => now()->addDays($day + $index)->setTime(9 + $index, 0),
                    'ends_at' => now()->addDays($day + $index)->setTime(9 + $index, 50),
                ]);
            }
        }

        Patient::factory(8)->create();

        $patient = Patient::factory()->create([
            'user_id' => User::factory()->create([
                'name' => 'Patient User',
                'email' => 'patient@example.com',
            ])->id,
            'sickness' => 'adhd',
            'medicated' => true,
            'in_treatment' => false,
        ]);

        $timeslot = AvailableTimeslot::query()
            ->whereHas('doctor.sicknesses', fn ($query) => $query->where('sickness', $patient->sickness))
            ->where('is_available', true)
            ->first();

        if ($timeslot) {
            Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $timeslot->doctor_id,
                'available_timeslot_id' => $timeslot->id,
                'status' => 'booked',
            ]);

            $timeslot->update(['is_available' => false]);
        }
    }
}
