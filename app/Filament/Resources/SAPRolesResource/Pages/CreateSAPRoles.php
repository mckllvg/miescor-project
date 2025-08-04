<?php

namespace App\Filament\Resources\SAPRolesResource\Pages;

use App\Filament\Resources\SAPRolesResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateSAPRoles extends CreateRecord
{

    protected static ?string $title = 'Create SAP Role';

    protected static string $resource = SAPRolesResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('SAP Role Added')
            ->body('The SAP role has been added successfully.')
            ->sendToDatabase(auth()->user());
    }
}
