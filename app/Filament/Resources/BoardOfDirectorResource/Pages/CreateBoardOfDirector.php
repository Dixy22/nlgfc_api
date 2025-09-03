<?php

namespace App\Filament\Resources\BoardOfDirectorResource\Pages;

use App\Filament\Resources\BoardOfDirectorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBoardOfDirector extends CreateRecord
{
    protected static string $resource = BoardOfDirectorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Executive Management created.';
    }
}
