<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SAPPermissionResource\Pages;
use App\Filament\Resources\SAPPermissionResource\RelationManagers;
use App\Models\SAPPermission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SAPPermissionResource extends Resource
{
    protected static ?string $model = SAPPermission::class;
    protected static ?string $navigationIcon = 'heroicon-o-lock-closed';
    protected static ?string $navigationGroup = 'SAP';
    protected static ?string $pluralModelLabel = 'SAP Permissions';
    
    public static function getNavigationLabel(): string
    {
        return 'SAP Permissions';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]) ->emptyStateHeading('No SAP permissions yet');;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSAPPermissions::route('/'),
            'create' => Pages\CreateSAPPermission::route('/create'),
            'edit' => Pages\EditSAPPermission::route('/{record}/edit'),
        ];
    }
}
