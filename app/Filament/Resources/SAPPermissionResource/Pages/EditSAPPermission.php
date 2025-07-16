<?php

namespace App\Filament\Resources\SAPPermissionResource\Pages;

use App\Filament\Resources\SAPPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSAPPermission extends EditRecord
{
    protected static string $resource = SAPPermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
