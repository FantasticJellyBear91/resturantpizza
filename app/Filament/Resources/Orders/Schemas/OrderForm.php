<?php

namespace App\Filament\Resources\Orders\Schemas;

use Afsakar\LeafletMapPicker\LeafletMapPicker;
use App\Models\Branch;
use App\Models\City;
use App\Models\Menu;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

use Illuminate\Support\Str;
use function Pest\Laravel\get;


class OrderForm
{

    public static function configure(Schema $schema): Schema
    {
        $priceUnit = [];
        $mena = Menu::all();
        $menuTitle = [];
        foreach ($mena as $menas) {
            $menuTitle[]=$menas->title;
            $priceUnit[]=$menas->price;
        }
        return $schema
            ->components([
                Select::make('customer_id')
                    ->relationship('customer', 'first_name')
                    ->required(),
                TextInput::make('serial_order')
                    ->required()
                    ->default(fn () => now()->format('Ym') . '-' . strtoupper(Str::random(8)))
                    ->unique()
                    ->readOnly(),
                Select::make('city_id')
                    ->options(City::get()->pluck('title', 'id'))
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
                    ->live()
                    ->afterStateUpdated(function (Set $set, $state){
                        $branch = Branch::find($state);
                        if ($branch && $branch->location) {
                            $set('location', $branch->location);
                        }}),
                LeafletMapPicker::make('location')
                    ->label("Branch location")
                    ->height('450px')
                    ->clickable()
                    ->draggable()
                    ->defaultLocation([
                        'lat' => 41.7151,
                        'lng' => 44.8271
                    ])
                    ->defaultZoom(16),
                Repeater::make('order_items')
                    ->schema([

                        Select::make('menu_id')
                            ->label("Select Items")
                            ->options($menuTitle)
                            ->required()
                            ->afterStateUpdated(function (Set $set, Get $get){
                                $unitprice1 = Menu::find($get('menu_id'));
                                $set('price', $unitprice1?->price);
                                $set('total_price', $unitprice1?->price * $get('count'));
                            })
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->live(),
                        TextInput::make('count')
                            ->numeric()
                            ->required()
                            ->afterStateUpdated(function (Set $set, Get $get){
                                $set('total_price', $get('price') * $get('count'));
                            })
                            ->live()
                            ->minValue(1),
                        TextInput::make('price')

                            ->label("Unit Price")
                            ->required()
                            ->readOnly(),
                        TextInput::make('total_price')
                            ->required()
                            ->label("Total Price")
                            ->readOnly(),

                    ])
                ->minItems(1)
                ->maxItems(100)
                ->relationship(),
            ]);
    }
}
