<?php

namespace App\Filament\Resources\LocalAuthorityResource\Pages;

use App\Filament\Resources\LocalAuthorityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLocalAuthority extends CreateRecord
{
    protected static string $resource = LocalAuthorityResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'New Local Authority Created';
    }
}
