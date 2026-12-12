<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Models\Branch;
use App\Models\Reservation_Hours;
use App\Models\Table;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Utilities\Get;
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
                    ->live(),
                Select::make('table_id')
                    ->relationship('table', 'table_number')
                    ->required()
                    ->label("Table")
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
                    ->live(),
                Select::make('reservation_hours_id')
                    ->label('Hours')
                    ->required()
                    ->options(function (Get $get) {
                        $branchId = $get('branch_id');
                        $tableId = $get('table_id');
                        $reservedAt = $get('reserved_at');

                        if (!$branchId || !$tableId || !$reservedAt) {
                            return [];
                        }

                        return Reservation_Hours::query()
                            ->where('branch_id', $get('branch_id'))
                            ->whereDoesntHave('reservations', function ($query) use ($tableId, $reservedAt) {
                                $query->where('table_id', $tableId)
                                    ->whereDate('reserved_at', $reservedAt);
                            })
                            ->get()
                            ->mapWithKeys(fn ($hour) => [
                                $hour->id => "{$hour->from} - {$hour->to}",
                            ])
                            ->toArray();
                    })
                    ->options(function (Get $get){
                        return Reservation_Hours::query()
                            ->where('branch_id', $get('branch_id'))
                            ->pluck('from', 'id')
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
