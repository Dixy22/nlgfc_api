<?php

namespace App\Filament\Resources\LANewsResource\Pages;

use App\Filament\Resources\LANewsResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLANews extends CreateRecord
{
    protected static string $resource = LANewsResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        
        // If user is DIO (has local_authority_id), ensure it's set
        if (!$user->is_nlgfc && $user->local_authority_id) {
            $data['local_authority_id'] = $user->local_authority_id;
        }
        
        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'LANews Created';
    }
}
