<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Permission\Models\Permission as ModelsPermission;
use Illuminate\Support\Facades\Auth;


class Permission extends ModelsPermission
{
    use HasFactory;

    public static function canCreate(): bool
    {
        return true;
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
