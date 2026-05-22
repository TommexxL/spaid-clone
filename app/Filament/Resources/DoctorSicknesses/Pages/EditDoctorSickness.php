<?php

namespace App\Filament\Resources\DoctorSicknesses\Pages;

use App\Filament\Resources\DoctorSicknesses\DoctorSicknessResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDoctorSickness extends EditRecord
{
    protected static string $resource = DoctorSicknessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
