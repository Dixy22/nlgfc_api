<?php

namespace App\Filament\Resources\LANewsResource\Pages;

use App\Filament\Resources\LANewsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLANews extends EditRecord
{
    protected static string $resource = LANewsResource::class;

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
        return 'LANews Updated';
    }

    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }
}
