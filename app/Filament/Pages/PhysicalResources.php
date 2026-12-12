<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class PhysicalResources extends Page
{
    protected static ?string $navigationLabel = 'Tables And Reservation';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.physical-resources';
}
