<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use App\Filament\Resources\SAPBasisResource\Pages;

class SAPBasisResource extends Resource
{
    protected static ?string $model = null; // Set your model if you had one
    protected static ?string $navigationIcon = 'heroicon-o-document';
    protected static ?string $navigationLabel = 'SAP Basis';
    protected static ?string $navigationGroup = null;

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSAPBasis::route('/'),
        ];
    }
}
