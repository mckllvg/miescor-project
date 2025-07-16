<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Spatie\Permission\Models\Permission as ModelsPermission;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;;


class Permission extends ModelsPermission
{
    use HasFactory;

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['CBDI', 'superadmin']);
    }
}
