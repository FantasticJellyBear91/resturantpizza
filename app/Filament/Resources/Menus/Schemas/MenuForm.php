<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;

class MenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')->relationship('category', 'title')->required(),
                FileUpload::make('image')
                ->label("Image")
                ->disk('public')
                ->image()
                ->multiple(),
                TextInput::make('title')->required(),
                TextInput::make('price')->required()
            ]);
    }
}
