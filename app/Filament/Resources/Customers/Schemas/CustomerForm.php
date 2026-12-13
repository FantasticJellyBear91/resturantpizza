<?php

namespace App\Filament\Resources\Customers\Schemas;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use App\Models\Branch;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use function Laravel\Prompts\select;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('city_id')
                    ->relationship('city', 'title')
                    ->required()
                    ->live()
                    ->searchable()
                    ->preload(),


                Select::make('branch_id')
                    ->relationship('branch', 'branch_location')
                    ->required()
                    ->label("Branch")
                    ->options(function (Get $get) {
                        return Branch::query()
                            ->where('city_id', $get('city_id'))
                            ->pluck('branch_location', 'id')
                            ->toArray();
                    })
                    ->afterStateUpdated(function (Set $set, $state){
                        $branch = Branch::find($state);
                        if ($branch && $branch->location) {
                            $set('location', $branch->location);
                        }})
                    ->live(),

                TextInput::make('first_name')
                ->required()
                ->maxLength(50)
                ->unique(),
                TextInput::make('last_name')
                    ->required()
                    ->maxLength(50)
                    ->unique(),
                TextInput::make('phone_number')
                    ->required()
                    ->maxLength(50)
//                  ->regex("[^0-8]123718489")
                    ->numeric()
                    ->unique(),
                LeafletMapPicker::make('location')
                    ->required()
                    ->draggable()
                    ->label("House Location")
                    ->defaultZoom(15)
                    ->defaultLocation([
                        'lat' => 33.7151,
                        'lng' => 53.8271
                    ])
                    ->height('450px'),


            ]);
    }
}
