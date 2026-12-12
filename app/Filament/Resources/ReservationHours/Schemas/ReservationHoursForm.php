<?php

namespace App\Filament\Resources\ReservationHours\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class ReservationHoursForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TimePicker::make('from')
                    ->required()
                    ->seconds(false)
                    ->minutesStep(5)
                    ->live(),
                TimePicker::make('to')
                    ->required()
                    ->seconds(false)
                    ->minutesStep(5),
                Select::make('branch_id')
                    ->relationship('branch', 'branch_location')
                    ->required(),
            ]);
    }
}
