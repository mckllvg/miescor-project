<?php

namespace App\Filament\Resources\RequestApprovalResource\Pages;

use App\Filament\Resources\RequestApprovalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRequestApproval extends EditRecord
{
    protected static string $resource = RequestApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
