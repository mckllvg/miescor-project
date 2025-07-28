<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SAPPermission extends Model
{
    protected $fillable = [
        'role_id',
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

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

}
