<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Request;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use App\Filament\Resources\RequestResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\RequestResource\RelationManagers;

class RequestResource extends Resource
{
    protected static ?string $model = Request::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-plus';

    protected static ?string $navigationGroup = 'Request Management';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([Forms\Components\Section::make('Employee Personal Details')
                ->schema([
                 Forms\Components\Select::make('user_id')
                    ->options(User::query()->pluck('name', 'id'))
                    ->searchable()
                    ->required()
                    ->label('Employee Name')
                    ->live()
                    ->reactive()
                    ->afterStateUpdated(function (Get $get, Set $set) {
                        $user = $get('user_id');
                        if ($user){
                            $user = User::find($user);
                            $set('email', $user->email);
                            $set('personnel_no', $user->personnel_no);
                            // $set('position_id', $user->position_name);
                        } else{
                            $set('email', null);
                            $set('personnel_no', null);
                            // $set('position_id', null);
                        }
                    }),

                Forms\Components\TextInput::make('email')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('personnel_no')
                    ->required()
                    ->maxLength(255)
                    ->label('Personnel Number'),
                Forms\Components\Select::make('position_id')
                    ->options(\App\Models\Position::query()->pluck('position', 'id'))
                    ->searchable()
                    ->required()
                    ->label('Position'),
                Forms\Components\TextInput::make('costcenter_id')
                    ->maxLength(255)
                    ->label('Cost Center'),
                Forms\Components\TextInput::make('wbs_id')
                    ->maxLength(255)
                    ->label('WBS'),

                ])->columns(2), 
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('position.position')
                    ->sortable(),
                    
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
            'index' => Pages\ListRequests::route('/'),
            'create' => Pages\CreateRequest::route('/create'),
            'edit' => Pages\EditRequest::route('/{record}/edit'),
            'sap-approval' => Pages\SAPApproval::route('/{record}/approval'),
           
        ];
    }
}
