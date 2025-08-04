<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SAPRolesResource\Pages;
use App\Filament\Resources\SAPRolesResource\RelationManagers;
use App\Models\SAPRoles;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SAPRolesResource extends Resource
{
    protected static ?string $model = SAPRoles::class;
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationGroup = 'SAP';
    protected static ?string $pluralModelLabel = 'SAP Roles';
    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return 'SAP Roles';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('SAP Role Details')
                ->schema([
                    Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Name'),
                ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Name')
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
            ->emptyStateHeading('No SAP roles yet');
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
            'index' => Pages\ListSAPRoles::route('/'),
            'create' => Pages\CreateSAPRoles::route('/create'),
            'edit' => Pages\EditSAPRoles::route('/{record}/edit'),
        ];
    }

}
