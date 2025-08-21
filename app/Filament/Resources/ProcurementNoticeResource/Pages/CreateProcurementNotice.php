<?php

namespace App\Filament\Resources\ProcurementNoticeResource\Pages;

use App\Filament\Resources\ProcurementNoticeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProcurementNotice extends CreateRecord
{
    protected static string $resource = ProcurementNoticeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Procurement Notice created';
    }
}
