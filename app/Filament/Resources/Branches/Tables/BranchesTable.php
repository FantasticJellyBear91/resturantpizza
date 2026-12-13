<?php

namespace App\Filament\Resources\Branches\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Tiptap\Nodes\Text;

class BranchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('city.title')
                    ->numeric()
                    ->sortable()
                    ->label("شهر"),
                TextColumn::make('branch_location')
                    ->searchable()
                    ->label("شعبه"),
                TextColumn::make('location')
                    ->searchable()
                    ->label("lan و lat"),
                TextColumn::make('active')
                    ->sortable()
                    ->label("فعال"),
                TextColumn::make('opening_hours')
                    ->searchable()
                    ->sortable()
                    ->label("ساعت باز"),
                TextColumn::make('closing_hours')
                    ->searchable()
                    ->sortable()
                    ->label("ساعت بستن"),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
