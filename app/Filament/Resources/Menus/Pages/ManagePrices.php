<?php

namespace App\Filament\Resources\Menus\Pages;

use App\Filament\Resources\Menus\MenuResource;
use App\Models\Menu;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class ManagePrices extends Page
{
    protected static string $resource = MenuResource::class;

    protected static ?string $title = 'ویرایش قیمت منوها';

    protected string $view = 'filament.resources.menus.pages.manage-prices';

    public ?array $data = [];

    public function mount(): void
    {
        abort_unless(MenuResource::canViewAny(), 403);

        $this->form->fill([
            'menus' => MenuResource::getEloquentQuery()
                ->orderBy('title')
                ->get()
                ->filter(fn (Menu $menu): bool => MenuResource::canEdit($menu))
                ->map(fn (Menu $menu): array => [
                    'id' => $menu->getKey(),
                    'title' => $menu->title,
                    'price' => $menu->price,
                ])
                ->values()
                ->all(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Repeater::make('menus')
                    ->label('قیمت منوها')
                    ->schema([
                        Hidden::make('id')->required()->rules(['integer']),
                        TextInput::make('title')->label('نام منو')->disabled()->dehydrated(false),
                        TextInput::make('price')
                            ->label('قیمت')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(99999999.99)
                            ->rules(['decimal:0,2']),
                    ])
                    ->columns(2)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(MenuResource::canViewAny(), 403);

        $data = $this->form->getState();

        DB::transaction(function () use ($data): void {
            foreach ($data['menus'] ?? [] as $item) {
                $menu = MenuResource::getEloquentQuery()->findOrFail($item['id']);

                abort_unless(MenuResource::canEdit($menu), 403);

                $menu->price = $item['price'];
                $menu->save();
            }
        });

        Notification::make()->title('قیمت‌ها ذخیره شدند')->success()->send();
    }
}
