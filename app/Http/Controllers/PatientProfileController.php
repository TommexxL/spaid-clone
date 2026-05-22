<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientProfileRequest;
use App\Models\Doctor;
use App\Models\Patient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('patient.profile', [
            'patient' => $request->user()->patient,
            'sicknesses' => Patient::SICKNESSES,
        ]);
    }

    public function update(StorePatientProfileRequest $request): RedirectResponse
    {
        $patient = $request->user()->patient()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated(),
        );

        return redirect()->route('patient.sickness.show', $patient->sickness);
    }

    public function show(Request $request, string $sickness): View|RedirectResponse
    {
        $patient = $request->user()->patient;

        if (! $patient) {
            return redirect()->route('patient.profile.edit');
        }

        if ($patient->sickness !== $sickness) {
            return redirect()->route('patient.sickness.show', $patient->sickness);
        }

        $doctors = Doctor::query()
            ->with([
                'user',
                'availableTimeslots' => fn ($query) => $query
                    ->where('is_available', true)
                    ->where('starts_at', '>=', now())
                    ->orderBy('starts_at'),
            ])
            ->treats($sickness)
            ->whereHas('availableTimeslots', fn ($query) => $query
                ->where('is_available', true)
                ->where('starts_at', '>=', now()))
            ->orderBy('id')
            ->get();

        return view('patient.sickness', [
            'patient' => $patient->loadCount('appointments'),
            'doctors' => $doctors,
            'sickness' => $sickness,
        ]);
    }
}
