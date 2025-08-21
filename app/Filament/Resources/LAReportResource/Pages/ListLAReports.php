<?php

namespace App\Filament\Resources\LAReportResource\Pages;

use App\Filament\Resources\LAReportResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLAReports extends ListRecords
{
    protected static string $resource = LAReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
