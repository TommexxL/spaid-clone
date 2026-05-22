<?php

namespace App\Filament\Resources\DoctorSicknesses;

use App\Filament\Resources\DoctorSicknesses\Pages\CreateDoctorSickness;
use App\Filament\Resources\DoctorSicknesses\Pages\EditDoctorSickness;
use App\Filament\Resources\DoctorSicknesses\Pages\ListDoctorSicknesses;
use App\Filament\Resources\DoctorSicknesses\Schemas\DoctorSicknessForm;
use App\Filament\Resources\DoctorSicknesses\Tables\DoctorSicknessesTable;
use App\Models\DoctorSickness;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DoctorSicknessResource extends Resource
{
    protected static ?string $model = DoctorSickness::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return DoctorSicknessForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DoctorSicknessesTable::configure($table);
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
            'index' => ListDoctorSicknesses::route('/'),
            'create' => CreateDoctorSickness::route('/create'),
            'edit' => EditDoctorSickness::route('/{record}/edit'),
        ];
    }
}
