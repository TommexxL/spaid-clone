<?php

namespace App\Filament\Resources\DoctorSicknesses\Schemas;

use App\Models\Doctor;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class DoctorSicknessForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('doctor_id')
                    ->options(fn () => Doctor::query()->with('user')->get()->pluck('user.name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('sickness')
                    ->options(array_combine(Doctor::SICKNESSES, array_map('ucfirst', Doctor::SICKNESSES)))
                    ->required(),
            ]);
    }
}
