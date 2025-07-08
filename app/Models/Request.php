<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Request extends Model
{

    protected $fillable = [
        'name',
        'personnelno',
        'wbs',
        'position'

    ];

    public function position(): HasMany
    {
        return $this->hasMany(Position::class);
    }
}
