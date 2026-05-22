<?php

namespace App\Filament\Resources\AvailableTimeslots\Pages;

use App\Filament\Resources\AvailableTimeslots\AvailableTimeslotResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAvailableTimeslots extends ListRecords
{
    protected static string $resource = AvailableTimeslotResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
