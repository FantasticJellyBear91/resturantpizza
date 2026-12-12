<?php

namespace App\Filament\Resources\Tables\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
class TableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->relationship('branch', 'branch_location')
                    ->required(),
                TextInput::make('table_number')
                    ->required(),
                TextInput::make('amount_of_chairs')
                    ->required()
                    ->numeric(),
                TextInput::make('location')->default('Indoors'),
                Toggle::make('is_available')
                    ->required()
                    ->default(true),
            ]);
    }
}
