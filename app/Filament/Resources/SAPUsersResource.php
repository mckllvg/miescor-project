<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\SAPUsers;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SAPUsersResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SAPUsersResource\RelationManagers;
use Filament\Tables\Filters\SelectFilter;

class SAPUsersResource extends Resource
{
    protected static ?string $model = SAPUsers::class;
    protected static ?string $navigationGroup = 'Request Management';
    protected static ?string $pluralModelLabel = 'SAP Users';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
   
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Employee Personal Details')
                    ->schema([
                        Forms\Components\TextInput::make('user_name')
                            ->label('User Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('complete_name')
                            ->label('Complete Name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('cost_center')
                            ->label('Cost Center')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('wbs')
                            ->label('WBS')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('company')
                            ->label('Company')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'Active' => 'Active',
                                'Inactive' => 'Inactive',
                            ])
                            ->default('Active')
                            ->required(),
                    ])->columns(2),
            ])
            ->columns([
                'default' => 2,
                'sm' => 1,
                'md' => 2,
                'lg' => 2,      
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user_name')
                    ->label('User Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('complete_name')
                    ->label('Complete Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('cost_center')
                    ->label('Cost Center')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('wbs')
                    ->label('WBS')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('company')
                    ->label('Company')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Active' => 'Active',
                        'Inactive' => 'Inactive',
                    ]),
            ])->headerActions([
                //
            ])->actions([
                Tables\Actions\ViewAction::make(),
            ])->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])->emptyStateActions([
               //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListSAPUsers::route('/'),
            'create' => Pages\CreateSAPUsers::route('/create'),
            'edit' => Pages\EditSAPUsers::route('/{record}/edit'),
        ];
    }
}
