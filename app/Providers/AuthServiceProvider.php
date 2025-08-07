<?php

namespace App\Providers;

use App\Models\WBS;
use App\Models\Role;
use App\Models\User;
use App\Models\Request;
use App\Models\Position;
use App\Models\SAPRoles;
use App\Models\SAPUsers;
use App\Models\CostCenter;
use App\Models\Permission;
use App\Policies\WBSPolicy;
use App\Policies\RolePolicy;
use App\Policies\UserPolicy;
use App\Models\SAPPermission;
use App\Policies\RequestPolicy;
use App\Policies\ActivityPolicy;
use App\Policies\PositionPolicy;
use App\Policies\SAPRolesPolicy;
use App\Policies\SAPUsersPolicy;
use App\Policies\CostCenterPolicy;
use App\Policies\PermissionPolicy;
use App\Policies\ActivityLogPolicy;
use App\Policies\SAPPermissionPolicy;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    protected $policies = [
        Activity::class => ActivityPolicy::class,
        CostCenter::class => CostCenterPolicy::class,
        Permission::class => PermissionPolicy::class,
        Position::class => PositionPolicy::class,
        Request::class => RequestPolicy::class,
        Role::class => RolePolicy::class,
        SAPPermission::class => SAPPermissionPolicy::class,
        SAPRoles::class => SAPRolesPolicy::class,
        User::class => UserPolicy::class,
        WBS::class => WBSPolicy::class,
        SAPUsers::class => SAPUsersPolicy::class,

    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
