<?php

namespace App\Filament\Resources\LocalAuthorityResource\Pages;

use App\Filament\Resources\LocalAuthorityResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditLocalAuthority extends EditRecord
{
    protected static string $resource = LocalAuthorityResource::class;

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Local Authority Updated');
    }
}
