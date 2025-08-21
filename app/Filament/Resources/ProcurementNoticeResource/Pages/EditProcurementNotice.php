<?php

namespace App\Filament\Resources\ProcurementNoticeResource\Pages;

use App\Filament\Resources\ProcurementNoticeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProcurementNotice extends EditRecord
{
    protected static string $resource = ProcurementNoticeResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Procurement Notice Updated';
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }
}
