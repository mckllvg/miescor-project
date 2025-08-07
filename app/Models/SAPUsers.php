<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class SAPUsers extends Model
{
    protected $table = 'sap_users';

    protected $fillable = [
        'id',
        'user_name',
        'complete_name',
        'cost_center',
        'wbs',
        'company',
        'status',
    ];

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->hasRole('superadmin' || 'approver') ?? false;
    }
}
