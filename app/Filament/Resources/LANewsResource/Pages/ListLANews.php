<?php

namespace App\Filament\Resources\LANewsResource\Pages;

use App\Filament\Resources\LANewsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLANews extends ListRecords
{
    protected static string $resource = LANewsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
