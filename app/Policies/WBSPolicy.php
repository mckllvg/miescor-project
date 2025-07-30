<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WBS;
use Illuminate\Auth\Access\Response;

class WBSPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view-wbs');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, WBS $wBS)
    {
        return $user->hasPermissionTo('view-wbs');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create-wbs');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, WBS $wBS)
    {
        return $user->hasPermissionTo('update-wbs');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, WBS $wBS)
    {
        return $user->hasPermissionTo('delete-wbs');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, WBS $wBS)
    {
        return $user->hasPermissionTo('update-wbs');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, WBS $wBS)
    {
        return $user->hasPermissionTo('delete-wbs');
    }
}
