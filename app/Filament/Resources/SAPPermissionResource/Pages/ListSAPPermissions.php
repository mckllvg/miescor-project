<?php

namespace App\Filament\Resources\SAPPermissionResource\Pages;

use App\Filament\Resources\SAPPermissionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSAPPermissions extends ListRecords
{
    protected static string $resource = SAPPermissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Create New'),
        ];
    }
}
