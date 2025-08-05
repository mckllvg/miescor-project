<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\CostCenter;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\FormsComponent;
use Filament\Forms\Components\Section;
use Filament\Pages\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\BulkActionGroup;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CostCenterResource\Pages;
use App\Filament\Resources\CostCenterResource\RelationManagers;
use Filament\Tables\Actions\DeleteBulkAction;

class CostCenterResource extends Resource
{
    protected static ?string $model = CostCenter::class;
    protected static ?string $navigationGroup = 'Project Management';
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Cost Center Details')
                ->schema([
                    Forms\Components\TextInput::make('costcenter_name')
                            ->required()
                            ->maxLength(255)
                            ->label('Cost Center ID'),
                    Forms\Components\TextInput::make('costcenter_desc')
                            ->required()
                            ->maxLength(255)
                            ->label('Cost Center Description'),
            ])
                ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Tables\Columns\TextColumn::make('costcenter_name')
                ->label('Cost Center ID')
                ->sortable()
                ->searchable(),
                Tables\Columns\TextColumn::make('costcenter_desc')
                ->label('Cost Center')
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
            ])  ->emptyStateHeading('No cost center');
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
            'index' => Pages\ListCostCenters::route('/'),
            'create' => Pages\CreateCostCenter::route('/create'),
            'edit' => Pages\EditCostCenter::route('/{record}/edit'),
        ];
    }

}
