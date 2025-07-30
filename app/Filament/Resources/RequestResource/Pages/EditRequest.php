<?php

namespace App\Filament\Resources\RequestResource\Pages;

use Filament\Actions;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\RequestResource;

class EditRequest extends EditRecord
{
    protected static string $resource = RequestResource::class;
    protected static ?string $title = 'SAP Approval';

    public function getTitle(): string
    {
        return $this->record->reference_number ?? 'Edit Request';
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                \Filament\Forms\Components\Section::make('Employee Personal Details')
                    ->schema([
                        \Filament\Forms\Components\Select::make('user_id')
                            ->options(\App\Models\User::query()->pluck('name', 'id'))
                            ->searchable()
                            ->required()
                            ->label('Employee Name')
                            ->disabled()
                            ->dehydrated()
                            ->live()
                            ->reactive()
                            ->afterStateUpdated(function (\Filament\Forms\Get $get, \Filament\Forms\Set $set) {
                                $user = $get('user_id');
                                if ($user){
                                    $user = \App\Models\User::find($user);
                                    $set('email', $user->email);
                                    $set('personnel_no', $user->personnel_no);
                                    $set('name', $user->name);
                                } else{
                                    $set('email', null);
                                    $set('personnel_no', null);
                                    $set('name', null);
                                }
                            }),

                        \Filament\Forms\Components\TextInput::make('email')
                            ->required()
                            ->maxLength(255)
                            ->disabled(),
                        \Filament\Forms\Components\TextInput::make('personnel_no')
                            ->maxLength(255)
                            ->label('Personnel Number')
                            ->disabled(),
                        \Filament\Forms\Components\Select::make('position_id')
                            ->options(\App\Models\Position::query()->pluck('position', 'id'))
                            ->searchable()
                            ->required()
                            ->label('Position')
                            ->reactive(),
                        \Filament\Forms\Components\TextInput::make('costcenter_id')
                            ->maxLength(255)
                            ->label('Cost Center'),
                        \Filament\Forms\Components\TextInput::make('wbs_id')
                            ->required()
                            ->maxLength(255)
                            ->label('WBS'),
                        \Filament\Forms\Components\Hidden::make('approver_id')
                            ->default(function () {
                                return \App\Models\User::where('role', 'approver')->first()?->id;
                            }),
                    ])
                    ->columns(2),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
            Actions\Action::make('approve')
                ->label('Approve')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->visible(fn ($record) =>
                    $record &&
                    $record->status === 'pending' &&
                    (Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                )
                ->form([
                    Textarea::make('approval_notes')
                        ->label('Approval Notes')
                        ->placeholder('Optional notes for approval...')
                ])
                ->action(function ($data) {
                    abort_unless(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'), 403);
        
                    $this->record->approve($data['approval_notes'] ?? null);
        
                    Notification::make()
                        ->title('Request Approved')
                        ->success()
                        ->send();
        
                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        
            Actions\Action::make('reject')
                ->label('Reject')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->visible(fn ($record) =>
                    $record &&
                    $record->status === 'pending' &&
                    (Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                )
                ->form([
                    Textarea::make('approval_notes')
                        ->label('Rejection Reason')
                        ->required()
                        ->placeholder('Please provide a reason for rejection...')
                ])
                ->action(function ($data) {
                    abort_unless(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'), 403);
        
                    $this->record->reject($data['approval_notes']);
        
                    Notification::make()
                        ->title('Request Rejected')
                        ->success()
                        ->send();
        
                    $this->redirect($this->getResource()::getUrl('index'));
                }),
        ];
    }
}
