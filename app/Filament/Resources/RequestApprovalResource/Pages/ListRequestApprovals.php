<?php

namespace App\Filament\Resources\RequestApprovalResource\Pages;

use App\Filament\Resources\RequestApprovalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRequestApprovals extends ListRecords
{
    protected static string $resource = RequestApprovalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Create New'),
        ];
    }
}
