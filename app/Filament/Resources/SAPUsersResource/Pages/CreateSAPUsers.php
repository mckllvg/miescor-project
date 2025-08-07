<?php

namespace App\Filament\Resources\SAPUsersResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\SAPUsersResource;

class CreateSAPUsers extends CreateRecord
{
    protected static string $resource = SAPUsersResource::class;
    protected static bool $canCreateAnother = false;
     protected static ?string $title = 'SAP Users';


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(' SAP User has been created')
            ->body('The SAP user has been created successfully.')
            ->sendToDatabase(auth()->user());
    }
}
