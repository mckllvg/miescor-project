<?php

namespace App\Policies;

use App\Models\Request;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view-request');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Request $request)
    {
        return $user->hasPermissionTo('view-request');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create-request');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Request $request)
    {
        return $user->hasPermissionTo('update-request');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Request $request)
    {
        return $user->hasPermissionTo('delete-request');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Request $request)
    {
        return $user->hasPermissionTo('update-request');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Request $request)
    {
        return $user->hasPermissionTo('delete-request');
    }
}
