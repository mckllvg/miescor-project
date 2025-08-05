<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class CostCenter extends Model
{
    protected $fillable = [
        'id',
        'costcenter_name',
        'costcenter_desc',
        'created_by',
        'updated_by',
    ];

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->hasRole('superadmin') ?? false;
    }
}
