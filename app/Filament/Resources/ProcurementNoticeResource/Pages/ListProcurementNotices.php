<?php

namespace App\Filament\Resources\ProcurementNoticeResource\Pages;

use App\Filament\Resources\ProcurementNoticeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProcurementNotices extends ListRecords
{
    protected static string $resource = ProcurementNoticeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
