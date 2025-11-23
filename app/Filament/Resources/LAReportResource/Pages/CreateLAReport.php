<?php

namespace App\Filament\Resources\LAReportResource\Pages;

use App\Filament\Resources\LAReportResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLAReport extends CreateRecord
{
    protected static string $resource = LAReportResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        
        // If user is DIO (has local_authority_id), ensure it's set
        if (!$user->is_nlgfc && $user->local_authority_id) {
            $data['local_authority_id'] = $user->local_authority_id;
        }
        
        return $data;
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'LA Report Created';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
