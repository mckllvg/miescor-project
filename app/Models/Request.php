<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Request extends Model
{

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'position_id',
        'wbs_id',
        'costcenter_id',
        'approver_id',
        'status',

    ];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
