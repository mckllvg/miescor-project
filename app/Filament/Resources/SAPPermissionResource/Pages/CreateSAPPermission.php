<?php

namespace App\Filament\Resources\SAPPermissionResource\Pages;

use App\Filament\Resources\SAPPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateSAPPermission extends CreateRecord
{
    protected static ?string $title = 'Create SAP Permission';

    protected static string $resource = SAPPermissionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('SAP Permission Added')
            ->body('The SAP permission has been added successfully.')
            ->sendToDatabase(auth()->user());
    }
}
