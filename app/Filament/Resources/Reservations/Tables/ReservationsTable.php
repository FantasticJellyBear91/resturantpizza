<?php

namespace App\Filament\Resources\Reservations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('branch.branch_location')
                    ->searchable(),
                TextColumn::make('table.table_number')
                    ->searchable(),
                TextColumn::make('customer.first_name')
                    ->searchable()
                    ->formatStateUsing(fn ($record) =>
                    $record->customer->first_name . ', ' . $record->customer->last_name),
                TextColumn::make('reserved_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('status')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('reservation_hours.from')
                    ->dateTime()
                    ->sortable()
                    ->formatStateUsing(fn ($record) =>
                        $record->reservation_hours->from . ' - ' . $record->reservation_hours->to)
                    ->label("Reservation Hour"),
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
