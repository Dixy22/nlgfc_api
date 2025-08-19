<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{Repeater, TextInput, Textarea, Select, ColorPicker};
use Guava\FilamentIconPicker\Forms\IconPicker;

class ValuesGridBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            Select::make('columns_md')
                ->label('Columns (md)')
                ->options(['1'=>'1','2'=>'2'])
                ->default('2'),

            ColorPicker::make('tile_bg')->default('#F9FAFB'),
            ColorPicker::make('tile_border')->default('#E5E7EB'),
            ColorPicker::make('hover_border')->default('#BFDBFE'),

            Repeater::make('values')
                ->schema([
                    IconPicker::make('icon')
                        ->label('Icon'),
                    TextInput::make('title')->required(),
                    Textarea::make('description')->rows(2),
                ]),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.values-grid-block';
    }
}

