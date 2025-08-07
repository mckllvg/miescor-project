<?php

namespace App\Models;

use App\Mail\SAPApproval;
use App\Mail\SAPRequestor;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Request extends Model
{
    protected $fillable = [
        'reference_number',
        'user_id',
        'name',
        'email',
        'personnel_no',
        'company',
        'position_id',
        'sap_role_id',
        'wbs_id',
        'costcenter_id',
        'approver_id',
        'status',
        'approval_notes',
        'approved_at',
        'rejected_at',
        'sap_processed_at',
    ];

    protected static function booted()
    {
        static::creating(function ($request) {
            if (empty($request->reference_number)) {
                $year = date('Y');
                $prefix = 'REF-' . $year . '-';
                $lastRequest = self::where('reference_number', 'like', $prefix . '%')
                    ->orderByDesc('id')
                    ->first();
                if ($lastRequest && preg_match('/REF-' . $year . '-(\\d+)/', $lastRequest->reference_number, $matches)) {
                    $nextNumber = (int)$matches[1] + 1;
                } else {
                    $nextNumber = 1000;
                }
                $request->reference_number = $prefix . $nextNumber;
            }
            // Set default status to pending
            if (empty($request->status)) {
                $request->status = 'pending';
            }
        });

        static::created(function ($request) {
            // Send email notification to approver when request is created
            $request->notifyApprover();
            // Send email notification to requestor that their request was created
            $request->notifyRequestor('created');
        });
    }

    protected $casts = [
        'sap_role_id' => 'array',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'sap_processed_at' => 'datetime',
        'sap_role_id' => 'array', 
    ];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function sapRole(): BelongsTo
    {
        return $this->belongsTo(SAPRoles::class, 'sap_role_id');
    }

    public function sapPermission(): BelongsTo
    {
        return $this->belongsTo(SAPPermission::class);
    }

    public function approve($notes = null)
    {
        $this->update([
            'status' => 'approved',
            'approval_notes' => $notes,
            'approved_at' => now(),
        ]);

        // Notify Requestor
        $this->notifyRequestor('approved');
    }

    public function reject($notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'approval_notes' => $notes,
            'rejected_at' => now(),
        ]);

        // Notify Requestor
        $this->notifyRequestor('rejected');
    }

    public function markAsSAPProcessed()
    {
        $this->update([
            'sap_processed_at' => now(),
        ]);

        // Notify Requestor that SAP processing is completed
        $this->notifyRequestor('completed');
    }



    public function notifyRequestor($status)
    {
        $to = $this->user ? $this->user->email : $this->email;
        if ($to) {
            Mail::to($to)->send(new SAPRequestor($this, $status));
        }
    }

    private function notifyApprover()
    {
        if ($this->approver) {
            Mail::to($this->approver->email)->send(new \App\Mail\ApprovalRequest($this));
        }
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeForApproval($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForSAPProcessing($query)
    {
        return $query->where('status', 'approved')->whereNull('sap_processed_at');
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'position', 'approver']);
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        
        // Show to superadmin, requestor, and approver roles
        return $user->hasRole('superadmin') || 
               $user->hasRole('requestor') || 
               $user->hasRole('approver');
    }

    public function getSdTicketNoAttribute(): string
    {
        $prefix = match (strtolower($this->company ?? '')) {
            'miescor' => 'MI',
            'mbi' => 'MB',
            'mli' => 'ML',
            default => '',
        };
    
        $number = $this->personnel_no ?? '';
    
        return $prefix . $number;
    }
}
