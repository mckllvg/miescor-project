<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class WBS extends Model
{
    protected $fillable = [
        'id',
        'project_name',
        'project_desc',
        'wbs',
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
