<?php

namespace App\Filament\Blocks;

use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;
use Filament\Forms\Components\{RichEditor, Select, Toggle};

class RichTextBlock extends BaseBlock
{
    public static function getCategory(): string
    {
        return 'About';
    }
    public static function getBlockSchema(): array
    {
        return [
            RichEditor::make('content')
                ->label('Content')
                ->toolbarButtons([
                    'bold','italic','underline','h2','h3','blockquote',
                    'orderedList','bulletList','link','codeBlock','redo','undo',
                ])
                ->required(),

            Select::make('max_width')
                ->label('Max Width')
                ->options([
                    'prose' => 'Readable (prose)',
                    'wide' => 'Wide',
                    'full' => 'Full width',
                ])
                ->default('prose'),

            Toggle::make('muted')
                ->label('Use muted text color')
                ->default(false),

            Toggle::make('lead')
                ->label('Use larger leading text')
                ->default(false),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.rich-text-block';
    }
}

