<?php

namespace App\Filament\Resources\SAPUsersResource\Pages;

use App\Filament\Resources\SAPUsersResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSAPUsers extends EditRecord
{
    protected static string $resource = SAPUsersResource::class;
     protected static ?string $title = 'SAP Users';

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
