<?php

namespace App\Filament\Resources\WBSResource\Pages;

use App\Filament\Resources\WBSResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditWBS extends EditRecord
{
    protected static ?string $title = 'Edit WBS';
    
    protected static string $resource = WBSResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->record->update([
            'updated_by' => auth()->id(),
        ]);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('WBS Updated')
            ->body('The WBS has been updated successfully.')
            ->sendToDatabase(auth()->user());
    }
}
