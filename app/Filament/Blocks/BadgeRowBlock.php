<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{Repeater, TextInput, ColorPicker};
use Guava\FilamentIconPicker\Forms\IconPicker;

class BadgeRowBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            Repeater::make('badges')
                ->schema([
                    TextInput::make('text')->required(),
                    IconPicker::make('icon'),
                    ColorPicker::make('bg')->label('Background')->default('#DBEAFE'),
                    ColorPicker::make('fg')->label('Text Color')->default('#1E40AF'),
                ]),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.badge-row-block';
    }
}

