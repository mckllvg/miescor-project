<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::disableQueryLog();
        LazyCollection::make(function () {
            $file = fopen(database_path('seeders/Data/users.csv'), 'r');
            while (($line = fgetcsv($file, 4096)) !== false) {
                $dataString = implode(',', $line);
                $row = explode(',', $dataString);
                yield $row;
            }
            fclose($file);
        })
            ->chunk(1000)
            ->each(function ($lines) {
                DB::table('users')->insert($lines->map(function ($line) {
                    return [
                        'id' => $line[0],
                        'personnel_no' => $line[1] ?? null,
                        'name' => $line[2],
                        'first_name' => $line[3] ?? null,
                        'middle_name' => $line[4] ?? null,
                        'last_name' => $line[5] ?? null,
                        'email' => $line[6] ?? null,
                        'sub_area' => $line[7],
                        'organizational_unit' => $line[8],
                        'employee_group' => $line[9],
                        'position_name' => $line[10],
                        'cost_center' => $line[11],
                        'cost_center_name' => $line[12],
                        'start_of_tenure' => $line[13],
                        'email_verified_at' => $line[14] ? now() : null,
                        'password' => Hash::make($line[15] ?? 'password'),
                        'remember_token' => $line[16] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                })->toArray());
            });
    }
}
