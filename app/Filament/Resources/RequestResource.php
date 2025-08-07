<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use App\Models\Request;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Position;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\SAPPermission;
use Illuminate\Support\Carbon;
use Filament\Resources\Resource;
use Tables\Columns\DateTimeColumn;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use App\Filament\Exports\RequestExporter;
use Filament\Tables\Actions\ExportAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Filament\Tables\Actions\ExportBulkAction;
use App\Filament\Resources\RequestResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\RequestResource\RelationManagers;

class RequestResource extends Resource
{
    protected static ?string $model = Request::class;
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
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\TextInput::make('personnel_no')
                            // ->required()
                            ->maxLength(255)
                            ->label('Personnel Number')
                            ->disabled()
                            ->dehydrated(),

                            Forms\Components\Select::make('company')
                            ->label('Company')
                            ->options(
                                \App\Models\SAPPermission::query()
                                    ->select('company')
                                    ->distinct()
                                    ->orderBy('company')
                                    ->pluck('company', 'company')
                            )
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                $positionId = $get('position_id');
                        
                                if ($positionId) {
                                    $roles = \App\Models\SAPPermission::query()
                                        ->where('role_id', $positionId)
                                        ->where('company', $state)
                                        ->get(['id', 'name']);
                        
                                    $set('sap_role_id', $roles->pluck('id')->toArray());
                                    $set('sap_role_names', $roles->pluck('name')->toArray());
                                } else {
                                    $set('sap_role_id', []);
                                    $set('sap_role_names', []);
                                }
                            }),
                        
                        Forms\Components\Select::make('position_id')
                            ->label('Position')
                            ->options(\App\Models\Position::query()->pluck('position', 'id'))
                            ->searchable()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, Forms\Get $get, $state) {
                                $company = $get('company');
                        
                                if ($company) {
                                    $roles = \App\Models\SAPPermission::query()
                                        ->where('role_id', $state)
                                        ->where('company', $company)
                                        ->get(['id', 'name']);
                        
                                    $set('sap_role_id', $roles->pluck('id')->toArray());
                                    $set('sap_role_names', $roles->pluck('name')->toArray());
                                } else {
                                    $set('sap_role_id', []);
                                    $set('sap_role_names', []);
                                }
                            }),
                
                        Forms\Components\Select::make('sap_role_id')
                            ->label('SAP Roles')
                            ->multiple()
                            ->options(\App\Models\SAPPermission::pluck('name', 'id'))
                            ->disabled()
                            ->dehydrated()
                            ->visible(fn () => Auth::user()?->hasRole('superadmin')),

                        Forms\Components\Hidden::make('sap_role_id')
                            ->dehydrated()
                            ->visible(fn () => !Auth::user()?->hasRole('superadmin')),
                                                    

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
                    ])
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

                Tables\Columns\TextColumn::make('user.personnel_no')
                    ->searchable()
                    ->sortable()
                    ->label('Personnel No'),

                Tables\Columns\TextColumn::make('position.position')
                    ->sortable()
                    ->toggleable(),

                // Tables\Columns\TextColumn::make('sap_role_id')
                //     ->label('SAP Roles')
                //     ->formatStateUsing(function ($state) {
                //         if (!$state) return [];
                
                //         $ids = explode(',', $state);
                //         return \App\Models\SAPPermission::whereIn('id', $ids)->pluck('name');
                //     })
                //     ->badge()
                //     ->color('gray') // or use a closure to color-code by role
                //     ->sortable()
                //     ->searchable()
                //     ->limitList(3),
                     
                    Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(function ($state, $record) {
                        if ($record->sap_processed_at) {
                            return 'Completed at ' . $record->sap_processed_at->format('Y-m-d H:i');
                        }
                        return ucfirst($state);
                    })
                    ->color(function ($state, $record) {
                        return $record->sap_processed_at
                            ? 'info'
                            : match ($state) {
                                'pending' => 'warning',
                                'approved' => 'success',
                                'rejected' => 'danger',
                                'completed' => 'info',
                                default => 'secondary',
                            };
                    })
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

                Tables\Columns\TextColumn::make('sd_ticket_no')
                    ->label('SD Ticket No')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'completed' => 'Completed',
                    ]),

                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_at')
                            ->placeholder(fn ($state): string => 'Dec 18, ' . now()->subYear()->format('Y')),
                        Forms\Components\DatePicker::make('updated_at')
                            ->placeholder(fn ($state): string => now()->format('M d, Y')),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_at'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['updated_at'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('updated_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['created_at'] ?? null) {
                            $indicators['created_at'] = 'Created at ' . Carbon::parse($data['created_at'])->toFormattedDateString();
                        }
                        if ($data['updated_at'] ?? null) {
                            $indicators['updated_at'] = 'Updated at ' . Carbon::parse($data['updated_at'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->visible(fn ($record) => $record && $record->status === 'pending'),
                    
                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->visible(fn ($record) => 
                        $record && 
                        $record->status === 'pending' && 
                        (Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                    )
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
            ])
            ->emptyStateHeading('No requests yet');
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
}
