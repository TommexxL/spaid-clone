<?php

namespace App\Filament\Resources\Doctors\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DoctorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name', fn ($query) => $query->where('role', 'doctor'))
                    ->searchable()
                    ->preload()
                    ->required(),
                Textarea::make('bio')
                    ->rows(4)
                    ->maxLength(1000),
            ]);
    }
}
