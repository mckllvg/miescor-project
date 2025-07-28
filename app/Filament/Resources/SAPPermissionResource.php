<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Position;
use App\Models\SAPRoles;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\SAPPermission;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SAPPermissionResource\Pages;
use App\Filament\Resources\SAPPermissionResource\RelationManagers;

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
            Forms\Components\Section::make('SAP Permission Details')
                ->schema([
                Forms\Components\Select::make('name')
                    ->options(Position::all()->pluck('position', 'id'))
                    ->required()
                    ->label('Job Position')
                    ->searchable(),
                Forms\Components\Select::make('role_id')
                    ->options(SAPRoles::all()->pluck('name', 'id'))
                    ->required()
                    ->label('SAP Role')
                    ->searchable(),
                Forms\Components\TextInput::make('company')
                    ->required()
                    ->maxLength(255)
                    ->label('Company'),
            ])
                ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Job Position')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('role.name')
                    ->label('SAP Role')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('company')
                    ->label('Company')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No SAP permissions yet');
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
