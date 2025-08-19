<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{Repeater, TextInput, Textarea, Toggle, Select};
use Guava\FilamentIconPicker\Forms\IconPicker;

class BulletListBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            Select::make('style')
                ->label('List Style')
                ->options([
                    'checks' => 'Checks',
                    'bullets' => 'Bullets',
                    'numbers' => 'Numbered',
                ])
                ->default('checks'),

            Toggle::make('show_leading_icons')
                ->label('Show leading icons')
                ->default(true),

            IconPicker::make('default_icon')
                ->label('Default Icon')
                ->default('heroicon-o-check'),

            Select::make('columns')
                ->label('Columns')
                ->options(['1'=>'1','2'=>'2'])
                ->default('1'),

            Repeater::make('items')
                ->label('List Items')
                ->schema([
                    TextInput::make('label')->label('Text')->required(),
                    Textarea::make('description')->rows(2),
                    IconPicker::make('icon')->label('Icon'),
                ]),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.bullet-list-block';
    }
}

