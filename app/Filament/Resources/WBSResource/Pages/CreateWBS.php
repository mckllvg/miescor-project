<?php

namespace App\Filament\Resources\WBSResource\Pages;

use App\Filament\Resources\WBSResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWBS extends CreateRecord
{
    protected static string $resource = WBSResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}

