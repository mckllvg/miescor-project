<?php

namespace App\Filament\Resources\RequestResource\Pages;

use App\Models\User;
use Filament\Actions;
use App\Models\Request;
use Filament\Forms\Form;
use App\Mail\SAPRequestor;
use Filament\Actions\Action;
use App\Models\SAPPermission;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\RequestResource;

class SAPApproval extends Page
{
    protected static string $resource = RequestResource::class;
    protected static string $view = 'filament.resources.request-resource.pages.sap-approval';
    protected static ?string $title = 'SAP Approval';

    public ?Request $record = null;
    public ?array $data = [];

    public function getReferenceNumber(): ?string
    {
        return $this->record->reference_number ?? null;
    }

    public function getSapRolesProperty(): array
    {
        $ids = is_array($this->record->sap_role_id)
            ? $this->record->sap_role_id
            : explode(',', $this->record->sap_role_id ?? '');
    
        return SAPPermission::whereIn('id', $ids)->pluck('name')->toArray();
    }

    public function getHeaderActions(): array
    {
        return [
                Action::make('SAP Approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->action(function () {
                        abort_unless(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'), 403);
            
                        $this->record->status = 'approved';
                        $this->record->approved_at = now();
                        $this->record->save();
            
                        Notification::make()
                            ->title('SAP Request Approved!')
                            ->success()
                            ->body('The request has been approved.')
                            ->send();
            
                        $this->record->notifyRequestor('approved');
            
                        $this->redirect(route('filament.admin.resources.requests.index'));
                    })
                    ->hidden(fn () =>
                        $this->record->status === 'rejected' ||
                        $this->record->status === 'approved' ||
                        !(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                    )
                    ->disabled(fn () =>
                        $this->record->status === 'approved' ||
                        !(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                    ),
            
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
                        abort_unless(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'), 403);
            
                        $this->record->status = 'rejected';
                        $this->record->approval_notes = $data['approval_notes'];
                        $this->record->rejected_at = now();
                        $this->record->save();
            
                        Notification::make()
                            ->title('Request Rejected!')
                            ->danger()
                            ->body('The SAP request has been rejected.')
                            ->send();
            
                        $this->record->notifyRequestor('rejected');
            
                        $this->redirect(route('filament.admin.resources.requests.index'));
                    })
                    ->hidden(fn () =>
                        $this->record->status === 'approved' ||
                        $this->record->status === 'rejected' ||
                        !(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                    )
                    ->disabled(fn () =>
                        $this->record->status === 'rejected' ||
                        !(Auth::user()->hasRole('approver') || Auth::user()->hasRole('superadmin'))
                    ),
            ];
    }
    
}
