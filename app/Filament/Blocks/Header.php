<?php

namespace App\Filament\Blocks;

use Filament\Forms\Components\TextInput;
use Redberry\PageBuilderPlugin\Abstracts\BaseBlock;

class Header extends BaseBlock
{

    public static function getBlockSchema(): array
    {
        return [
             TextInput::make('text')
                ->label('Header Text')
                ->required(),
        ];
    }

    public static function getView(): ?string
    {
        return 'admin.blocks.header';
    }
}
