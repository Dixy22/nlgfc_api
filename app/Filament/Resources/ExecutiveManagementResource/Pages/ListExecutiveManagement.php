<?php

namespace App\Filament\Resources\ExecutiveManagementResource\Pages;

use App\Filament\Resources\ExecutiveManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExecutiveManagement extends ListRecords
{
    protected static string $resource = ExecutiveManagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
