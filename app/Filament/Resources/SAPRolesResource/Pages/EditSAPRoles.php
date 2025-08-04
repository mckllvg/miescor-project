<?php

namespace App\Filament\Resources\SAPRolesResource\Pages;

use App\Filament\Resources\SAPRolesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditSAPRoles extends EditRecord
{

    protected static ?string $title = 'Edit SAP Role';

    protected static string $resource = SAPRolesResource::class;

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
            ->title('SAP Role Updated')
            ->body('The SAP role has been updated successfully.')
            ->sendToDatabase(auth()->user());
    }
}
