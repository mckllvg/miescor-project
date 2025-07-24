<?php

namespace App\Filament\Resources\SAPRolesResource\Pages;

use App\Filament\Resources\SAPRolesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSAPRoles extends ListRecords
{
    protected static string $resource = SAPRolesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Create New'),
        ];
    }
}
