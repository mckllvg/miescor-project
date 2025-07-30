<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Auth\Access\Response;

class ActivityPolicy
{
    public function viewAny(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function view(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function create(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function update(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function delete(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function restore(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }

    public function forceDelete(User $user)
    {
        if ($user->hasPermissionTo('view-logs')) {
            return true;
        }
        return false;
    }
}