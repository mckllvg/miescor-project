<?php

namespace App\Filament\Resources\RequestResource\Pages;

use App\Filament\Resources\RequestResource;
use Filament\Actions;
use Filament\Resources\Pages\Page;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use App\Models\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\SAPRequestor;
use Filament\Actions\Action;

class SAPApproval extends Page
{
    protected static string $resource = RequestResource::class;

    protected static string $view = 'filament.resources.request-resource.pages.sap-approval';

    public ?Request $record = null;
    public ?array $data = [];

    // public function mount($record): void
    // {
    //     $this->record = Request::with(['user', 'position', 'approver'])->findOrFail($record);
        
    //     // Check if request is still pending
    //     if ($this->record->status !== 'pending') {
    //         abort(400, 'This request has already been processed.');
    //     }
    // }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Request Details')
                    ->schema([
                        TextInput::make('employee_name')
                            ->label('Employee Name')
                            ->default($this->record->name)
                            ->disabled(),
                        TextInput::make('email')
                            ->label('Email')
                            ->default($this->record->email)
                            ->disabled(),
                        TextInput::make('personnel_no')
                            ->label('Personnel Number')
                            ->default($this->record->personnel_no)
                            ->disabled(),
                        TextInput::make('position')
                            ->label('Position')
                            ->default($this->record->position->position ?? 'N/A')
                            ->disabled(),
                        TextInput::make('costcenter_id')
                            ->label('Cost Center')
                            ->default($this->record->costcenter_id ?? 'N/A')
                            ->disabled(),
                        TextInput::make('wbs_id')
                            ->label('WBS')
                            ->default($this->record->wbs_id ?? 'N/A')
                            ->disabled(),
                    ])->columns(2),
            ]);
    }

    public function getHeaderActions(): array
    {
        return [
            Action::make('SAP Approve')
                ->label('Approve')
                ->icon('heroicon-o-check')
                ->color('success')
                ->action(function () {
                    $this->record->status = 'approved';
                    $this->record->approved_at = now();
                    $this->record->save();

                    Notification::make()
                        ->title('Request Approved!')
                        ->success()
                        ->body('The request has been approved.')
                        ->send();

                    
                    $approverEmail = $this->record->chrt_head?->approver_email;

                        if ($approverEmail) {
                            $SAPRecord = Request::findOrFail($this->record->id);

                            Mail::to($approverEmail)
                                ->queue(new SAPRequestor($SAPRecord));
                        }
                })
                ->hidden(fn () => $this->record->status === 'rejected' || $this->record->status === 'approved')
                ->disabled(fn () => $this->record->status === 'approved'),

            Action::make('SAP Reject')
                ->label('Reject')
                ->icon('heroicon-o-x-mark')
                ->color('danger')
                ->requiresConfirmation()
                ->modalHeading('Reject Request')
                ->modalDescription('Are you sure you want to reject this request?')
                ->modalSubmitActionLabel('Yes, reject it')
                ->modalCancelActionLabel('Cancel')
                ->form([
                    Textarea::make('approval_notes')
                        ->label('Rejection Reason')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->status = 'rejected';
                    $this->record->approval_notes = $data['approval_notes'];
                    $this->record->rejected_at = now();
                    $this->record->save();

                    Notification::make()
                        ->title('Request Rejected!')
                        ->danger()
                        ->body('The request has been rejected.')
                        ->send();

                        $approverEmail = $this->record->requestor->email;

                        if ($approverEmail) {
                            $SAPRecord = Request::findOrFail($this->record->id);
    
                            Mail::to($approverEmail)->queue(new SAPRequestor($SAPRecord));
                        }
                })
                ->hidden(fn () => $this->record->status === 'approved' || $this->record->status === 'rejected')
                ->disabled(fn () => $this->record->status === 'rejected'),
        ];
    }
}
