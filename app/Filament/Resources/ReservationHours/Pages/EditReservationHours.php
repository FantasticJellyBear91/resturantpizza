<?php

namespace App\Filament\Resources\ReservationHours\Pages;

use App\Filament\Resources\ReservationHours\ReservationHoursResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditReservationHours extends EditRecord
{
    protected static string $resource = ReservationHoursResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
