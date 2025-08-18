<?php

namespace App\Filament\Resources\LocalAuthorityResource\Pages;

use App\Filament\Resources\LocalAuthorityResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLocalAuthorities extends ListRecords
{
    protected static string $resource = LocalAuthorityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
