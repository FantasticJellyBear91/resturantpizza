<?php

namespace App\Filament\Widgets;
use App\Models\City;
use Filament\Widgets\ChartWidget;

class MyCityWidget extends ChartWidget
{
    protected ?string $heading = 'How many branches are located per city';
    protected bool $isCollapsible = true;
    protected function getData(): array
    {
        $citi = City::all();
        $citiTitle = [];
        $citiCount = [];
        foreach ($citi as $cityy) {
            $citiTitle[]=$cityy->title;
            $citiCount[]=$cityy->branches()->count();
        }
            return [
                'datasets' => [[

                    'data' => $citiCount,
                    'backgroundColor' => [
                        '#EF4444',
                        '#3B82F6',
                        '#10B981',
                        '#F59E0B',
                        '#8B5CF6',]
                ]],

                'labels' => $citiTitle
            ];
        }

        protected
        function getType(): string
        {
            return 'doughnut';
        }
    }
