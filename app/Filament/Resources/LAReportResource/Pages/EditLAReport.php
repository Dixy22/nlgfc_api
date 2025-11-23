<?php

namespace App\Filament\Resources\LAReportResource\Pages;

use App\Filament\Resources\LAReportResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLAReport extends EditRecord
{
    protected static string $resource = LAReportResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = Auth::user();
        
        // If user is DIO (has local_authority_id), ensure it's preserved and not changed
        if (!$user->is_nlgfc && $user->local_authority_id) {
            $data['local_authority_id'] = $user->local_authority_id;
        }
        
        return $data;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'LA Report Updated';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
