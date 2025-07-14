<?php

namespace App\Filament\Resources\RequestResource\Pages;

use Filament\Actions;
use Illuminate\Support\Facades\Mail;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\RequestResource;
use App\Mail\SAPApproval;


class CreateRequest extends CreateRecord
{
    protected static string $resource = RequestResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Request has been created')
            ->body('The request has been created successfully.');
    }

    protected function afterCreate(): void
    {
        Mail::to('approver@example.com')->send(
            new SAPApproval($this->record)
        );
    }
    }
