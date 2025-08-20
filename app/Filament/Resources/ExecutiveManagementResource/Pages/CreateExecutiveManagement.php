<?php

namespace App\Filament\Resources\ExecutiveManagementResource\Pages;

use App\Filament\Resources\ExecutiveManagementResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExecutiveManagement extends CreateRecord
{
    protected static string $resource = ExecutiveManagementResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'New Executive Management added.';
    }
}
