<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use App\Models\AvailableTimeslot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AppointmentController extends Controller
{
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            return redirect()->route('patient.profile.edit');
        }

        if ($patient->appointments()->where('status', 'booked')->count() >= 2) {
            throw ValidationException::withMessages([
                'available_timeslot_id' => __('You can book a maximum of two appointments.'),
            ]);
        }

        DB::transaction(function () use ($request, $patient): void {
            $timeslot = AvailableTimeslot::query()
                ->with('doctor.sicknesses')
                ->whereKey($request->validated('available_timeslot_id'))
                ->where('is_available', true)
                ->lockForUpdate()
                ->firstOrFail();

            $canTreatSickness = $timeslot->doctor->sicknesses
                ->contains('sickness', $patient->sickness);

            if (! $canTreatSickness) {
                throw ValidationException::withMessages([
                    'available_timeslot_id' => __('This doctor does not treat your selected sickness.'),
                ]);
            }

            Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $timeslot->doctor_id,
                'available_timeslot_id' => $timeslot->id,
                'status' => 'booked',
            ]);

            $timeslot->update(['is_available' => false]);
        });

        return back()->with('status', 'appointment-booked');
    }
}
