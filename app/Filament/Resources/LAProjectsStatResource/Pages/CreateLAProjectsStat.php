<?php

namespace App\Filament\Resources\LAProjectsStatResource\Pages;

use App\Filament\Resources\LAProjectsStatResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateLAProjectsStat extends CreateRecord
{
    protected static string $resource = LAProjectsStatResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'LA Projects Stat Created';
    }
}
