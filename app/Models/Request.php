<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Mail;
use App\Mail\SAPApproval;
use App\Mail\SAPRequestor;

class Request extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'personnel_no',
        'position_id',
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
            // Set default status to pending
            if (empty($request->status)) {
                $request->status = 'pending';
            }
        });

        static::created(function ($request) {
            // Send email notification to approver when request is created
            $request->notifyApprover();
        });
    }

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'sap_processed_at' => 'datetime',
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

    public function approve($notes = null)
    {
        $this->update([
            'status' => 'approved',
            'approval_notes' => $notes,
            'approved_at' => now(),
        ]);

        // Notify SAP Basis
        $this->notifySAPBasis();
        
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
    }

    // private function notifySAPBasis()
    // {
    //     // Find SAP Basis users (you can customize this logic)
    //     $sapBasisUsers = User::where('role', 'sap_basis')->get();
        
    //     foreach ($sapBasisUsers as $user) {
    //         Mail::to($user->email)->send(new SAPApproval($this));
    //     }
    // }

    private function notifyRequestor($status)
    {
        Mail::to($this->email)->send(new SAPRequestor($this, $status));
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
}
