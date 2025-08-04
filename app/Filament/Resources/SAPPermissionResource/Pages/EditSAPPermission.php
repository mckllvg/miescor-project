<?php

namespace App\Filament\Resources\SAPPermissionResource\Pages;

use App\Filament\Resources\SAPPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditSAPPermission extends EditRecord
{
    protected static ?string $title = 'Edit SAP Permission';

    protected static string $resource = SAPPermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('SAP Permission Updated')
            ->body('The SAP permission has been updated successfully.')
            ->sendToDatabase(auth()->user());
    }
}
