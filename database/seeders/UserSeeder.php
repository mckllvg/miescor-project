<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::disableQueryLog();
        
        // $file = fopen(database_path('seeders/Data/users.csv'), 'r');
        
        // // Skip the header row
        // fgetcsv($file, 4096);
        
        // LazyCollection::make(function () use ($file) {
        //     while (($line = fgetcsv($file, 4096)) !== false) {
        //         yield $line;
        //     }
        //     fclose($file);
        // })
        //     ->chunk(1000)
        //     ->each(function ($lines) {
        //         DB::table('users')->insert($lines->map(function ($line) {
        //             return [
        //                 'id' => $line[0],
        //                 'personnel_no' => $line[1] ?? null,
        //                 'name' => $line[2] ?? null,
        //                 'first_name' => $line[3] ?? null,
        //                 'middle_name' => $line[4] ?? null,
        //                 'last_name' => $line[5] ?? null,
        //                 'email' => $line[6] ?? null,
        //                 'sub_area' => $line[7] ?? null,
        //                 'alternative_email' => $line[8] ?? null,
        //                 'employee_status' => $line[9] ?? null,
        //                 'gender' => $line[10] ?? null,
        //                 'title' => $line[11] ?? null,
        //                 'organizational_unit' => $line[12] ?? null,
        //                 'employee_group' => $line[13] ?? null,
        //                 'position_name' => $line[14] ?? null,
        //                 'cost_center' => $line[15] ?? null,
        //                 'cost_center_name' => $line[16] ?? null,
        //                 'start_of_tenure' => $line[17] ?? null,
        //                 'email_verified_at' => $line[18] ? now() : null,
        //                 'password' => Hash::make($line[19] ?? 'password'),
        //                 'avatar_url' => $line[20] ?? null,
        //                 'remember_token' => $line[21] ?? null,
        //                 'role' => 'user', // Default role for imported users
        //                 'created_at' => $line[22] ?? now(),
        //                 'updated_at' => $line[23] ?? now(),
        //             ];
        //         })->toArray());
        //     });

        // Create additional users with specific roles for testing
        $requestor = User::create([
            'name' => 'Admin User',
            'email' => 'ictojt@miescor.ph',
            'password' => Hash::make('password'),
        ]);
        $requestor->assignRole('requestor');

        //   $requestor = User::create([
        //     'name' => 'Service Desk',
        //     'email' => 'ict.servicedesk@miescor.ph',
        //     'password' => Hash::make('password'),
        // ]);
        // $requestor->assignRole('requestor');

        $approver = User::create([
            'name' => 'JC Llobrera',
            'email' => 'jclllobrera@miescor.ph',
            'password' => Hash::make('password'),
        ]);
        $approver->assignRole('approver');

        // $approver = User::create([
        //     'name' => 'Gonzales',
        //     'email' => '',
        //     'password' => Hash::make('password'),
        // ]);
        // $approver->assignRole('approver');




    }
}
