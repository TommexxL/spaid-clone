<?php

namespace App\Filament\Resources\DoctorSicknesses\Pages;

use App\Filament\Resources\DoctorSicknesses\DoctorSicknessResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDoctorSicknesses extends ListRecords
{
    protected static string $resource = DoctorSicknessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
