<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title', )
                    ->required()
                    ->maxLength(30)
                    ->validationMessages([
                        'required' => 'لطفاً نامی وارد کنید',
                        'alpha' => 'لطفاً عدد وارد نکنید',
                        'unique' => 'شهر از قبل وجود دارد'
                    ])
                    ->alpha()
                    ->unique(),
            ]);
    }
}
