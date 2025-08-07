<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

            $this->call([
                PermissionSeeder::class,
                UserSeeder::class,
                PositionsSeeder::class,
                SAPRolesSeeder::class,
                SAPPermissionSeeder::class,
                WBSSeeder::class,
                CostCenterSeeder::class,
                SAPUsersSeeder::class,
            ]);
    }
}
