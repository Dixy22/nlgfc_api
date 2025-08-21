<?php

namespace App\Filament\Resources\LAReportResource\Pages;

use App\Filament\Resources\LAReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLAReport extends CreateRecord
{
    protected static string $resource = LAReportResource::class;

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'LA Report Created';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
