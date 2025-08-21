<?php

namespace App\Filament\Resources\LAReportResource\Pages;

use App\Filament\Resources\LAReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLAReport extends EditRecord
{
    protected static string $resource = LAReportResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'LA Report Updated';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
