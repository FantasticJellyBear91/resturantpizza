<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\Branch;
use App\Models\Reservation;
use App\Models\Reservation_Hours;
use App\Models\Table;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('branch_id')
                    ->relationship('branch', 'branch_location')
                    ->required()
                    ->label("Branch")
                    ->afterStateUpdated(function (Set $set): void {
                        $set('table_id', null);
                        $set('reservation_hours_id', null);
                    })
                    ->live(),
                Select::make('table_id')
                    ->relationship('table', 'table_number')
                    ->required()
                    ->label("Table")
                    ->afterStateUpdated(fn (Set $set) => $set('reservation_hours_id', null))
                    ->options(function (Get $get){
                        return Table::query()
                            ->where('branch_id', $get('branch_id'))
                            ->pluck('table_number', 'id')
                            ->toArray();
                    })
                    ->live(),
                Select::make('customer_id')
                    ->relationship('customer', 'first_name')
                    ->required()
                    ->label("Customer"),
                DatePicker::make('reserved_at')
                    ->label("Reserved at: ")
                    ->required()
                    ->seconds(false)
                    ->minDate(today())
                    ->afterStateUpdated(fn (Set $set) => $set('reservation_hours_id', null))
                    ->live(),
                Select::make('reservation_hours_id')
                    ->label('Hours')
                    ->required()
                    ->options(function (Get $get, ?Reservation $record) {
                        $branchId = $get('branch_id');
                        $tableId = $get('table_id');
                        $reservedAt = $get('reserved_at');

                        if (!$branchId || !$tableId || !$reservedAt) {
                            return [];
                        }

                        return Reservation_Hours::query()
                            ->where('branch_id', $get('branch_id'))
                            ->whereDoesntHave('reservation', function ($query) use ($tableId, $reservedAt, $record) {
                                $query->where('table_id', $tableId)
                                    ->whereDate('reserved_at', $reservedAt)
                                    ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()));
                            })
                            ->get()
                            ->mapWithKeys(fn ($hour) => [
                                $hour->id => "{$hour->from} - {$hour->to}",
                            ])
                            ->toArray();
                    }),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
