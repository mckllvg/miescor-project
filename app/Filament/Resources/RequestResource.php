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
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\BulkAction;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ExportBulkAction;
use App\Filament\Exports\RequestExporter;

class RequestResource extends Resource
{
    protected static ?string $model = Request::class;
    protected static ?string $navigationIcon = 'heroicon-o-folder-plus';
    protected static ?string $navigationGroup = 'Request Management';
    protected static ?string $pluralModelLabel = 'SAP Requests';
    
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
                                    $set('name', $user->name);
                                } else{
                                    $set('email', null);
                                    $set('personnel_no', null);
                                    $set('name', null);
                                }
                            }),

                        Forms\Components\TextInput::make('email')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        Forms\Components\TextInput::make('personnel_no')
                            // ->required()
                            ->maxLength(255)
                            ->label('Personnel Number')
                            ->disabled(),
                        Forms\Components\Select::make('position_id')
                            ->options(\App\Models\Position::query()->pluck('position', 'id'))
                            ->searchable()
                            ->required()
                            ->label('Position')
                            ->reactive(),
                        // Forms\Components\Select::make('role_id')
                        //     ->label('Role')
                        //     ->options(function (Forms\Get $get) {
                        //         $positionId = $get('position_id');
                        //         if (!$positionId) {
                        //             return [];
                        //         }
                        //         return \App\Models\Role::where('position_id', $positionId)->pluck('name', 'id');
                        //     })
                        //     ->required()
                        //     ->searchable(),
                        Forms\Components\TextInput::make('costcenter_id')
                            ->maxLength(255)
                            ->label('Cost Center'),
                        Forms\Components\TextInput::make('wbs_id')
                            ->required()
                            ->maxLength(255)
                            ->label('WBS'),
                        // Forms\Components\TextInput::make('reference_number')
                        //     ->label('Reference #')
                        //     ->disabled()
                        //     ->dehydrated(false),
                        Forms\Components\Hidden::make('approver_id')
                            ->default(function () {
                                return \App\Models\User::where('email', 'jclllobrera@miescor.ph')->first()?->id;
                            }),
                    ]) // <-- Only one closing bracket here for the section
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('reference_number')
                ->label('Reference No.')
                ->sortable()
                ->searchable(),
                // Tables\Columns\TextColumn::make('user.name')
                //     ->searchable()
                //     ->sortable()
                //     ->label('Requestor'),
                // Tables\Columns\TextColumn::make('email')
                //     ->searchable()
                //     ->sortable(),
                Tables\Columns\TextColumn::make('user.personnel_no')
                    ->searchable()
                    ->sortable()
                    ->label('Personnel No'),
                Tables\Columns\TextColumn::make('position.position')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('role.role')
                    ->sortable(),
                // Tables\Columns\TextColumn::make('approver.name')
                //     ->sortable()
                //     ->label('Approver'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn ($state, $record) =>
                        $record->sap_processed_at ? 'Completed' : ucfirst($state)
                    )
                    ->color(fn ($state, $record) => $record->sap_processed_at
                        ? 'info'
                        : match ($state) {
                        'pending' => 'warning',
                         'approved' => 'success',
                         'rejected' => 'danger',
                          'completed' => 'info',
                        }
                    )
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->date()
                    ->sortable()
                    ->label('Requested At'),
                Tables\Columns\TextColumn::make('approved_at')
                    ->date()
                    ->sortable()
                    ->label('Approved At')
                    ->visible(fn ($record) => $record && $record->status === 'approved'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'completed' => 'Completed',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record && $record->status === 'pending'),
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn ($record) => $record && $record->status === 'pending')
                    ->url(fn ($record) => static::getUrl('sap-approval', ['record' => $record]))
                    ->openUrlInNewTab(false),
                Action::make('mark_sap_processed')
                    ->label('Mark as SAP Processed')
                    ->icon('heroicon-o-check')
                    ->color('info')
                    ->visible(fn ($record) => $record && $record->status === 'approved' && !$record->sap_processed_at)
                    ->action(function ($record) {
                        $record->markAsSAPProcessed();
                        
                        Notification::make()
                            ->title('Marked as SAP Processed')
                            ->success()
                            ->send();
                    }),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                ExportAction::make()->exporter(RequestExporter::class),
            ]) ->emptyStateHeading('No requests yet');;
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
            'sap-approval' => Pages\SAPApproval::route('/{record}/approve'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'position', 'approver']);
    }
}
