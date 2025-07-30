<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class SAPRoles extends Model
{
    protected $table = 's_a_p_roles';
    
    protected $fillable = [
        'name',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(SAPPermission::class, 'role_id');
    }

    public function request():BelongsTo
    {
        return $this->belongsTo(Request::class);
    }

    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->hasRole('superadmin') ?? false;
    }
}
