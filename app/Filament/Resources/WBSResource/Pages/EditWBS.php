<?php

namespace App\Filament\Resources\WBSResource\Pages;

use App\Filament\Resources\WBSResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWBS extends EditRecord
{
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
}
