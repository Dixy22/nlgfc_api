<?php

namespace App\Filament\Resources\LAProjectsStatResource\Pages;

use App\Filament\Resources\LAProjectsStatResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLAProjectsStat extends EditRecord
{
    protected static string $resource = LAProjectsStatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
