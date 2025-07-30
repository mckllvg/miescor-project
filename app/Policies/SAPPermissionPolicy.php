<?php

namespace App\Policies;

use App\Models\SAPPermission;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SAPPermissionPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view-sap-permission');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SAPPermission $sAPPermission)
    {
        return $user->hasPermissionTo('view-sap-permission');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create-sap-permission');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SAPPermission $sAPPermission)
    {
        return $user->hasPermissionTo('update-sap-permission');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SAPPermission $sAPPermission)
    {
        return $user->hasPermissionTo('delete-sap-permission');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SAPPermission $sAPPermission)
    {
        return $user->hasPermissionTo('update-sap-permission');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SAPPermission $sAPPermission)
    {
        return $user->hasPermissionTo('delete-sap-permission');
    }
}
