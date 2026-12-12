<?php

namespace App\Filament\Resources\Branches\Schemas;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Tiptap\Nodes\Text;

class BranchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('city_id')->relationship('city', 'title')->required(),
                TextInput::make('branch_location')
                    ->required(),
                TimePicker::make('opening_hours')
                    ->required()
                    ->minutesStep(15)
                    ->seconds(false),
                TimePicker::make('closing_hours')
                    ->required()
                    ->seconds(false)
                    ->minutesStep(15),
                Toggle::make('active')
                    ->required()
                    ->default(true),
                LeafletMapPicker::make('location')
                    ->required()
                    ->height('200px')
                    ->defaultLocation([
                        'lang' => 32.0214,
                        'lat' => 53.49214
                    ])
                    ->clickable()
                    ->draggable()
                    ->defaultZoom(20),
            ]);
    }
}
