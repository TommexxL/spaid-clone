<?php

namespace App\Filament\Resources\Patients\Schemas;

use App\Models\Patient;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PatientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name', fn ($query) => $query->where('role', 'patient'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('sickness')
                    ->options(array_combine(Patient::SICKNESSES, array_map('ucfirst', Patient::SICKNESSES)))
                    ->required(),
                Toggle::make('medicated')
                    ->required(),
                Toggle::make('in_treatment')
                    ->required(),
            ]);
    }
}
