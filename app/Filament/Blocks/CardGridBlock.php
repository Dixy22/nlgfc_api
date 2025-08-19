<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{Repeater, TextInput, Textarea, Select, Toggle, ColorPicker, FileUpload};
use Guava\FilamentIconPicker\Forms\IconPicker;

class CardGridBlock extends BaseBlock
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

            Select::make('columns_lg')
                ->label('Columns (lg)')
                ->options(['1'=>'1','2'=>'2'])
                ->default('2'),

            ColorPicker::make('card_border')
                ->label('Card Border Color')
                ->default('#E5E7EB'),

            Repeater::make('cards')
                ->schema([
                    TextInput::make('title')->required(),
                    Textarea::make('body')->rows(3),
                    IconPicker::make('icon'),
                    FileUpload::make('image')->image()->directory('about/cards'),
                    TextInput::make('link_label'),
                    TextInput::make('link_url')->url(),
                    Toggle::make('link_external')->default(false),
                    ColorPicker::make('tone')->label('Accent Color')->default('#1F2937'),
                ]),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.card-grid-block';
    }
}

