<?php

namespace App\Filament\Resources\ExecutiveManagementResource\Pages;

use App\Filament\Resources\ExecutiveManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExecutiveManagement extends EditRecord
{
    protected static string $resource = ExecutiveManagementResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Executive Management updated.';
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }
}
