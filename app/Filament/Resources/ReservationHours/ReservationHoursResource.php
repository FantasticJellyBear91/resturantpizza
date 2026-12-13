<?php

namespace App\Filament\Resources\ReservationHours;

use App\Filament\Resources\ReservationHours\Pages\CreateReservationHours;
use App\Filament\Resources\ReservationHours\Pages\EditReservationHours;
use App\Filament\Resources\ReservationHours\Pages\ListReservationHours;
use App\Filament\Resources\ReservationHours\Schemas\ReservationHoursForm;
use App\Filament\Resources\ReservationHours\Tables\ReservationHoursTable;
use App\Models\Reservation_Hours;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ReservationHoursResource extends Resource
{
    protected static ?string $model = Reservation_Hours::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Reservation_Hours';

    public static function getNavigationLabel(): string
    {
        return __('messages.reservationhour');
    }

    protected static string|\UnitEnum|null $navigationGroup = 'Orders And Reservations';

    public static function form(Schema $schema): Schema
    {
        return ReservationHoursForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReservationHoursTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReservationHours::route('/'),
            'create' => CreateReservationHours::route('/create'),
            'edit' => EditReservationHours::route('/{record}/edit'),
        ];
    }
}
