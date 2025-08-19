<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{TextInput, Select, RichEditor, Toggle};

class ProjectContentBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'Projects';
    }

    public static function getBlockSchema(): array
    {
        return [
            TextInput::make('title')
                ->label('Title')
                ->required(),

            TextInput::make('label')
                ->label('Small Header Label')
                ->placeholder('e.g. ACTIVE Project'),

            Select::make('theme')
                ->label('Theme')
                ->options([
                    'blue' => 'Blue',
                    'emerald' => 'Emerald',
                    'indigo' => 'Indigo',
                    'purple' => 'Purple',
                    'orange' => 'Orange',
                    'rose' => 'Rose',
                ])
                ->default('blue'),

            Toggle::make('show_header')
                ->label('Show Header')
                ->default(true),

            RichEditor::make('body')
                ->label('Body')
                ->toolbarButtons([
                    'bold','italic','underline','h2','h3','blockquote',
                    'orderedList','bulletList','link','codeBlock','redo','undo',
                ])
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.project-content-block';
    }
}


