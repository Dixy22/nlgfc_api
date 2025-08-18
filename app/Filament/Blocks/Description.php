<?php

namespace App\Filament\Blocks;

use Filament\Forms\Components\RichEditor;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class Description extends BaseBlock
{
     public static function getBlockSchema(): array
    {
        return [
            RichEditor::make('text')
                ->label('Description')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.description';
    }
}
