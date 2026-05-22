<?php

namespace App\Filament\Resources\AvailableTimeslots;

use App\Filament\Resources\AvailableTimeslots\Pages\CreateAvailableTimeslot;
use App\Filament\Resources\AvailableTimeslots\Pages\EditAvailableTimeslot;
use App\Filament\Resources\AvailableTimeslots\Pages\ListAvailableTimeslots;
use App\Filament\Resources\AvailableTimeslots\Schemas\AvailableTimeslotForm;
use App\Filament\Resources\AvailableTimeslots\Tables\AvailableTimeslotsTable;
use App\Models\AvailableTimeslot;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AvailableTimeslotResource extends Resource
{
    protected static ?string $model = AvailableTimeslot::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AvailableTimeslotForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AvailableTimeslotsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAvailableTimeslots::route('/'),
            'create' => CreateAvailableTimeslot::route('/create'),
            'edit' => EditAvailableTimeslot::route('/{record}/edit'),
        ];
    }
}
