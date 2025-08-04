<?php

namespace App\Filament\Resources\WBSResource\Pages;

use App\Filament\Resources\WBSResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateWBS extends CreateRecord
{
    protected static ?string $title = 'Create WBS';

    protected static string $resource = WBSResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('WBS Added')
            ->body('The WBS has been added successfully.')
            ->sendToDatabase(auth()->user());
    }
}

