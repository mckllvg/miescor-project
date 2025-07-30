<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class SAPPermission extends Model
{
    protected $fillable = [
        'role_id', // This stores position_id
        'name',
        'company',
    ];

    public function role(): BelongsTo
    {
        return $this->belongsTo(SAPRoles::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'role_id'); // Use role_id as position_id
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        if (!$user) return false;
        
        // Explicitly hide from requestors and approvers
        if ($user->hasRole('requestor') || $user->hasRole('approver')) {
            return false;
        }
        
        // Only show to superadmin
        return $user->hasRole('superadmin');
    }

}
