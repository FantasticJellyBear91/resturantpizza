<?php

namespace App\Filament\Resources\ReservationHours\Pages;

use App\Filament\Resources\ReservationHours\ReservationHoursResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListReservationHours extends ListRecords
{
    protected static string $resource = ReservationHoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
