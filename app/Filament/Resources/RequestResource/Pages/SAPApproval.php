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
use App\Mail\SAPApproval as SAPApprovalMail;
use App\Mail\SAPRequestor;

class SAPApproval extends Page
{
    protected static string $resource = RequestResource::class;

    protected static string $view = 'filament.resources.request-resource.pages.sap-approval';

    public ?Request $record = null;
    public ?array $data = [];

    // public function mount($record): void
    // {
    //     $this->record = Request::with(['user', 'position', 'approver'])->findOrFail($record);
        
    //     // Authorization check can be added later if needed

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
                            ->value($this->record->name)
                            ->disabled(),
                        TextInput::make('email')
                            ->label('Email')
                            ->value($this->record->email)
                            ->disabled(),
                        TextInput::make('personnel_no')
                            ->label('Personnel Number')
                            ->value($this->record->personnel_no)
                            ->disabled(),
                        TextInput::make('position')
                            ->label('Position')
                            ->value($this->record->position->position ?? 'N/A')
                            ->disabled(),
                        TextInput::make('costcenter_id')
                            ->label('Cost Center')
                            ->value($this->record->costcenter_id ?? 'N/A')
                            ->disabled(),
                        TextInput::make('wbs_id')
                            ->label('WBS')
                            ->value($this->record->wbs_id ?? 'N/A')
                            ->disabled(),
                    ])->columns(2),

                Section::make('Approval Decision')
                    ->schema([
                        Select::make('decision')
                            ->label('Decision')
                            ->options([
                                'approve' => 'Approve',
                                'reject' => 'Reject',
                            ])
                            ->required()
                            ->reactive(),
                        Textarea::make('approval_notes')
                            ->label('Notes')
                            ->placeholder('Please provide your approval notes or rejection reason...')
                            ->required(fn ($get) => $get('decision') === 'reject')
                            ->rows(4),
                    ]),
            ]);
    }

    public function approve(): void
    {
        $this->validate();

        $decision = $this->data['decision'] ?? null;
        $notes = $this->data['approval_notes'] ?? null;

        if ($decision === 'approve') {
            $this->record->approve($notes);
            
            // // Send email to SAP Basis
            // $this->notifySAPBasis();
            
            // Send email to requestor
            $this->notifyRequestor('approved');
            
            Notification::make()
                ->title('Request Approved')
                ->success()
                ->body('The request has been approved and notifications have been sent.')
                ->send();
        } elseif ($decision === 'reject') {
            $this->record->reject($notes);
            
            // Send email to requestor only
            $this->notifyRequestor('rejected');
            
            Notification::make()
                ->title('Request Rejected')
                ->success()
                ->body('The request has been rejected and notification has been sent to the requestor.')
                ->send();
        }

        $this->redirect(route('filament.admin.resources.requests.index'));
    }

    private function notifySAPBasis(): void
    {
        $sapBasisUsers = User::where('role', 'sap_basis')->get();
        
        foreach ($sapBasisUsers as $user) {
            Mail::to($user->email)->send(new SAPApprovalMail($this->record));
        }
    }

    private function notifyRequestor(string $status): void
    {
        Mail::to($this->record->email)->send(new SAPRequestor($this->record, $status));
    }
}
