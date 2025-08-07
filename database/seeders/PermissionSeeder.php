<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    
        // cost center
        Permission::firstOrCreate(['name' => 'view-cost-center']);
        Permission::firstOrCreate(['name' => 'create-cost-center']);
        Permission::firstOrCreate(['name' => 'update-cost-center']);
        Permission::firstOrCreate(['name' => 'delete-cost-center']);

        // position
        Permission::firstOrCreate(['name' => 'view-position']);
        Permission::firstOrCreate(['name' => 'create-position']);
        Permission::firstOrCreate(['name' => 'update-position']);
        Permission::firstOrCreate(['name' => 'delete-position']);

        // request
        Permission::firstOrCreate(['name' => 'view-request']);
        Permission::firstOrCreate(['name' => 'create-request']);
        Permission::firstOrCreate(['name' => 'update-request']);
        Permission::firstOrCreate(['name' => 'delete-request']);

        // sap permission
        Permission::firstOrCreate(['name' => 'view-sap-permission']);
        Permission::firstOrCreate(['name' => 'create-sap-permission']);
        Permission::firstOrCreate(['name' => 'update-sap-permission']);
        Permission::firstOrCreate(['name' => 'delete-sap-permission']);

        // sap roles
        Permission::firstOrCreate(['name' => 'view-sap-roles']);
        Permission::firstOrCreate(['name' => 'create-sap-roles']);
        Permission::firstOrCreate(['name' => 'update-sap-roles']);
        Permission::firstOrCreate(['name' => 'delete-sap-roles']);

        // user
        Permission::firstOrCreate(['name' => 'view-user']);
        Permission::firstOrCreate(['name' => 'create-user']);
        Permission::firstOrCreate(['name' => 'update-user']);
        Permission::firstOrCreate(['name' => 'delete-user']);

        // wbs
        Permission::firstOrCreate(['name' => 'view-wbs']);
        Permission::firstOrCreate(['name' => 'create-wbs']);
        Permission::firstOrCreate(['name' => 'update-wbs']);
        Permission::firstOrCreate(['name' => 'delete-wbs']);

        Permission::firstOrCreate(['name' => 'view-logs']);

        Permission::firstOrCreate(['name' => 'view-sap-users']);
        Permission::firstOrCreate(['name' => 'create-sap-users']);
        Permission::firstOrCreate(['name' => 'update-sap-users']);
        Permission::firstOrCreate(['name' => 'delete-sap-users']);

        $this->command->info('Permissions created successfully!');

        $superadminRole = Role::firstOrCreate(['name' => 'superadmin']);
        $superadminRole->givePermissionTo([
            'create-cost-center','view-cost-center','update-cost-center','delete-cost-center',
            'create-position','view-position','update-position','delete-position',
            'create-request','view-request','update-request','delete-request',
            'create-sap-permission','view-sap-permission','update-sap-permission','delete-sap-permission',
            'create-sap-roles','update-sap-roles','view-sap-roles','delete-sap-roles',
            'create-user','view-user','update-user','delete-user',
            'create-wbs','view-wbs','update-wbs','delete-wbs',
            'view-logs', 
            'view-sap-users', 'create-sap-users', 'update-sap-users', 'delete-sap-users'
        ]);

        $requestorRole = Role::firstOrCreate(['name' => 'requestor']);
        $requestorRole->givePermissionTo([
            'create-request','view-request',
        ]);

        $approverRole = Role::firstOrCreate(['name' => 'approver']);
        $approverRole->givePermissionTo([
            'create-request','view-request','update-request','delete-request',
            'view-sap-users', 'create-sap-users', 'update-sap-users', 'delete-sap-users'
        ]);

        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->givePermissionTo([]);

        $this->command->info('Roles created successfully!');

        // Start transaction for better performance
        DB::beginTransaction();

        try {
            // Create and assign superadmin
            $admin = User::factory()->create([
                'name' => 'admin',
                'email' => 'iamboss@miescor.ph',
                'password' => Hash::make('4Dmi@50.MIESCoR'),
                'personnel_no' => 10000000,
                'email_verified_at' => now(),
            ]);
            $admin->assignRole('superadmin');
            $this->command->info('Admin user created and assigned superadmin role successfully');

            // Get total users to process
            $totalUsers = User::where('email', '!=', 'iamboss@miescor.ph')->count();
            $processedUsers = 0;

            // Process users in chunks of 1000 for memory efficiency
            User::where('email', '!=', 'iamboss@miescor.ph')
                ->chunk(1000, function ($users) use (&$processedUsers, $totalUsers) {
                    foreach ($users as $user) {
                        $user->assignRole('user');
                        $processedUsers++;
                    }

                    // Show progress
                    $percentage = round(($processedUsers / $totalUsers) * 100, 2);
                    $this->command->info("Processed {$processedUsers} of {$totalUsers} users ({$percentage}%)");
                });

            DB::commit();

            // Final statistics
            $this->command->info('Permission seeding completed successfully!');
            $this->command->table(
                ['Metric', 'Count'],
                [
                    ['Total Users', $totalUsers + 1],
                    ['Admin Users', 1],
                    ['Regular Users', $totalUsers],
                    ['Processed Successfully', $processedUsers]
                ]
            );

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('An error occurred: ' . $e->getMessage());
            throw $e;
        }
    }
}
