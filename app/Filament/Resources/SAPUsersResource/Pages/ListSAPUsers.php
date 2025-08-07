<?php

namespace App\Filament\Resources\SAPUsersResource\Pages;

use App\Filament\Resources\SAPUsersResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSAPUsers extends ListRecords
{
    protected static string $resource = SAPUsersResource::class;

     protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Create New'),
        ];
    }
}
