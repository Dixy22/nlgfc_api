<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{FileUpload, TextInput, Select, Toggle};

class ImageZoomableBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            FileUpload::make('image')
                ->label('Image')
                ->image()
                ->directory('about/organogram')
                ->required(),

            TextInput::make('alt')->maxLength(160),

            Select::make('initial_zoom')
                ->options(['50'=>'50','75'=>'75','100'=>'100','125'=>'125','150'=>'150'])
                ->default('100'),

            Select::make('min_zoom')
                ->options(['50'=>'50','75'=>'75','100'=>'100'])
                ->default('50'),

            Select::make('max_zoom')
                ->options(['125'=>'125','150'=>'150','175'=>'175','200'=>'200'])
                ->default('200'),

            Toggle::make('enable_download')->default(true),

            TextInput::make('download_filename')->default('organogram.png'),

            Select::make('height')
                ->options([
                    'h-80' => 'Short (20rem)',
                    'h-96' => 'Tall (24rem)',
                    'h-[32rem]' => 'XL (32rem)',
                ])
                ->default('h-96'),

            Toggle::make('show_loader')->default(true),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.image-zoomable-block';
    }
}

