<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{TextInput, Repeater, Select, Textarea};
use Guava\FilamentIconPicker\Forms\IconPicker;

class FeaturesGridBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'Delivery Systems';
    }

    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')
                ->label('Section Title')
                ->default('Key Features'),

            Select::make('columns')
                ->label('Columns (desktop)')
                ->options(['1' => '1', '2' => '2'])
                ->default('2'),

            Repeater::make('features')
                ->label('Features')
                ->schema([
                    IconPicker::make('icon')->label('Icon')->default('heroicon-o-sparkles'),
                    TextInput::make('icon_bg')->label('Icon Background Color')->default('#D1FAE5'),
                    TextInput::make('icon_color')->label('Icon Color')->default('#059669'),
                    TextInput::make('title')->label('Title')->required(),
                    Repeater::make('items')
                        ->label('Bullet Items')
                        ->schema([
                            Textarea::make('label')->label('Text')->rows(1)->required(),
                        ]),
                ])
                ->collapsed(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.features-grid-block';
    }
}


