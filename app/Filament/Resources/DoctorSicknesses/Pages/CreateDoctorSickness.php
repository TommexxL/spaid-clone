<?php

namespace App\Filament\Resources\DoctorSicknesses\Pages;

use App\Filament\Resources\DoctorSicknesses\DoctorSicknessResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDoctorSickness extends CreateRecord
{
    protected static string $resource = DoctorSicknessResource::class;
}
