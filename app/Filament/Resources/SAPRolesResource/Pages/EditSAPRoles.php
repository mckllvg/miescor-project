<?php

namespace App\Filament\Resources\SAPRolesResource\Pages;

use App\Filament\Resources\SAPRolesResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSAPRoles extends EditRecord
{
    protected static string $resource = SAPRolesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
