<?php

namespace App\Filament\Resources\LANewsResource\Pages;

use App\Filament\Resources\LANewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLANews extends CreateRecord
{
    protected static string $resource = LANewsResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'LANews Created';
    }
}
