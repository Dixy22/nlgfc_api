<?php

namespace App\Filament\Resources\BoardOfDirectorResource\Pages;

use App\Filament\Resources\BoardOfDirectorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBoardOfDirector extends EditRecord
{
    protected static string $resource = BoardOfDirectorResource::class;

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Board of Director updated.';
    }
}
