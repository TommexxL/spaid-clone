<?php

namespace App\Filament\Resources\AvailableTimeslots\Pages;

use App\Filament\Resources\AvailableTimeslots\AvailableTimeslotResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAvailableTimeslot extends EditRecord
{
    protected static string $resource = AvailableTimeslotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
