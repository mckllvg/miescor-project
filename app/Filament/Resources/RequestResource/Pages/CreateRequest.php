<?php

namespace App\Filament\Resources\RequestResource\Pages;

use Filament\Actions;
use App\Mail\SAPApproval;
use Illuminate\Support\Facades\Mail;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\RequestResource;


class CreateRequest extends CreateRecord
{
    protected static string $resource = RequestResource::class;
    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title(' SAP Request has been created')
            ->body('The SAP request has been created successfully.')
            ->sendToDatabase(auth()->user());
    }
}
