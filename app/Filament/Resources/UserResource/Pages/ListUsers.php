<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Imports\UserImporter;
use App\Filament\Exports\UserExporter;
use Filament\Actions\ImportAction;
use Filament\Actions\ExportAction;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make('Create New'),
            // ImportAction::make()
            //     ->importer(UserImporter::class)
            //     ->maxRows(500),
            // ExportAction::make()
            //     ->exporter(UserExporter::class)
            //     ->chunkSize(500)
        ];
    }

}
