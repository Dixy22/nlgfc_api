<?php

namespace App\Filament\Blocks;

use Guava\FilamentIconPicker\Forms\IconPicker;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{TextInput, Textarea, Select, ColorPicker};


class IconHeadingBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            IconPicker::make('icon')
                ->label('Icon'),


            TextInput::make('title')
                ->label('Heading')
                ->required()
                ->maxLength(120),

            Textarea::make('subheading')
                ->label('Subheading')
                ->rows(2)
                ->maxLength(300),

            Select::make('size')
                ->label('Heading Size')
                ->options([
                    'sm' => 'Small',
                    'md' => 'Medium',
                    'lg' => 'Large',
                    'xl' => 'XL',
                ])
                ->default('md'),

            Select::make('align')
                ->label('Alignment')
                ->options([
                    'left' => 'Left',
                    'center' => 'Center',
                    'right' => 'Right',
                ])
                ->default('left'),

            ColorPicker::make('icon_bg')
                ->label('Icon Background')
                ->default('#DBEAFE'),

            ColorPicker::make('icon_color')
                ->label('Icon Color')
                ->default('#2563EB'),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.icon-heading-block';
    }
}

