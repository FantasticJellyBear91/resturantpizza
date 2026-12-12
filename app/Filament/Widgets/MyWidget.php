<?php

namespace App\Filament\Widgets;

use App\Models\category;
use App\Models\City;
use App\Models\Menu;
use Filament\Widgets\ChartWidget;

class MyWidget extends ChartWidget
{
    protected ?string $heading = 'Category Use';
    protected bool $isCollapsible = true;


    protected function getData(): array
    {
        //$cats=category::get()->pluck('title');
       // $fod=Menu::get()->pluck('category_id');
        $cate=category::all();
        $categoryCount=[];
        $categoryTitle=[];
        foreach ($cate as $cati) {
            $categoryTitle[]=$cati->title;
            $categoryCount[]=$cati->menus()->count();
        }

        return ['datasets' =>
            [[
            'label' => 'How much a category is used',
            'data' => $categoryCount,
             'backgroundColor' => '#C99415'
            ]
            ],



            'labels' => $categoryTitle

        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}






