<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class MostOrderedItem extends ChartWidget
{
    protected ?string $heading = 'Most Ordered Item';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
