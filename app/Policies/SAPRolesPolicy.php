<?php

namespace App\Policies;

use App\Models\SAPRoles;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SAPRolesPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermissionTo('view-sap-roles');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SAPRoles $sAPRoles)
    {
        return $user->hasPermissionTo('view-sap-roles');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->hasPermissionTo('create-sap-roles');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SAPRoles $sAPRoles)
    {
        return $user->hasPermissionTo('update-sap-roles');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SAPRoles $sAPRoles)
    {
        return $user->hasPermissionTo('delete-sap-roles');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SAPRoles $sAPRoles)
    {
        return $user->hasPermissionTo('update-sap-roles');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SAPRoles $sAPRoles)
    {
        return $user->hasPermissionTo('delete-sap-roles');
    }
}
