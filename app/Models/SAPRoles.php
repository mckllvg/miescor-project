<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
}
