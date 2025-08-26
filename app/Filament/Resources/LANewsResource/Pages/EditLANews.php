<?php

namespace App\Filament\Resources\LANewsResource\Pages;

use App\Filament\Resources\LANewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLANews extends EditRecord
{
    protected static string $resource = LANewsResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'LANews Updated';
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }
}
