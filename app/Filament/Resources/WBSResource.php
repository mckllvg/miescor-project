<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WBSResource\Pages;
use App\Filament\Resources\WBSResource\RelationManagers;
use App\Models\WBS;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WBSResource extends Resource
{
    protected static ?string $model = WBS::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $pluralModelLabel = 'WBS';
    protected static ?string $navigationGroup = 'Project Management';

    public static function getNavigationLabel(): string
    {
        return 'WBS';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project_name')
                ->label('Project Name')
                ->sortable()
                ->searchable(),

                Tables\Columns\TextColumn::make('project_desc')
                ->label('Project Description')
                ->sortable()
                ->searchable(), 
                
                Tables\Columns\TextColumn::make('wbs')
                ->label('WBS')
                ->sortable()
                ->searchable(),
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
            ])
            ->emptyStateHeading('No WBS');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('WBS Details')
                ->schema([
                    Forms\Components\TextInput::make('project_name')
                                ->required()
                                ->maxLength(255)
                                ->label('Project Name'),
                    Forms\Components\TextInput::make('project_desc')
                                ->required()
                                ->maxLength(255)
                                ->label('Project Description'),
                    Forms\Components\TextInput::make('wbs')
                                ->required()
                                ->maxLength(255)
                                ->label('WBS'),
            ])
            ->columnspan([
                'default' => 1,
                'sm' => 2,
                'md' => 2,
                'lg' => 2,
                'xl' => 2,
                '2xl' => 2,
            ])->columns([
                'default' => 1,
                'sm' => 2,
                'md' => 2,
                'lg' => 2,
                'xl' => 2,
                '2xl' => 2,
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
            'index' => Pages\ListWBS::route('/'),
            'create' => Pages\CreateWBS::route('/create'),
            'edit' => Pages\EditWBS::route('/{record}/edit'),
        ];
    }

}
