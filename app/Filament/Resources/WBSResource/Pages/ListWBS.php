<?php

namespace App\Filament\Resources\WBSResource\Pages;

use App\Filament\Resources\WBSResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWBS extends ListRecords
{
    protected static string $resource = WBSResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Create New'),
        ];
    }
}
