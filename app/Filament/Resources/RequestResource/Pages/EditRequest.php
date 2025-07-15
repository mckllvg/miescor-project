<?php

namespace App\Filament\Resources\RequestResource\Pages;

use App\Filament\Resources\RequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

class EditRequest extends EditRecord
{
    protected static string $resource = RequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
        //     Actions\Action::make('approve')
        //         ->label('Approve')
        //         ->icon('heroicon-o-check-circle')
        //         ->color('success')
        //         ->visible(fn ($record) => $record && $record->status === 'pending')
        //         ->form([
        //             Textarea::make('approval_notes')
        //                 ->label('Approval Notes')
        //                 ->placeholder('Optional notes for approval...')
        //         ])
        //         ->action(function ($data) {
        //             $this->record->approve($data['approval_notes'] ?? null);
                    
        //             Notification::make()
        //                 ->title('Request Approved')
        //                 ->success()
        //                 ->send();
                        
        //             $this->redirect($this->getResource()::getUrl('index'));
        //         }),
        //     Actions\Action::make('reject')
        //         ->label('Reject')
        //         ->icon('heroicon-o-x-circle')
        //         ->color('danger')
        //         ->visible(fn ($record) => $record && $record->status === 'pending')
        //         ->form([
        //             Textarea::make('approval_notes')
        //                 ->label('Rejection Reason')
        //                 ->required()
        //                 ->placeholder('Please provide a reason for rejection...')
        //         ])
        //         ->action(function ($data) {
        //             $this->record->reject($data['approval_notes']);
                    
        //             Notification::make()
        //                 ->title('Request Rejected')
        //                 ->success()
        //                 ->send();
                        
        //             $this->redirect($this->getResource()::getUrl('index'));
        //         }),
        ];
    }
}
