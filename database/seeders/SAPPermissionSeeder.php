<?php

namespace Database\Seeders;

use App\Models\SAPPermission;
use App\Models\SAPRoles;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;

class SAPPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Check if the CSV file exists
        $csvPath = database_path('seeders\Data\permissions.csv');
        
        if (file_exists($csvPath)) {
            // Read from CSV file using LazyCollection
            DB::disableQueryLog();
            LazyCollection::make(function () use ($csvPath) {
                $file = fopen($csvPath, 'r');
                while (($line = fgetcsv($file, 4096)) !== false) {
                    $dataString = implode(',', $line);
                    $row = explode(',', $dataString);
                    yield $row;
                }
                fclose($file);
            })
                ->chunk(1000)
                ->each(function ($lines) {
                    DB::table('s_a_p_permissions')->insert($lines->map(function ($line) {
                        // Use the second column (SAP role name) to find the role
                        $sapRoleName = trim($line[1]);
                        $permissionName = trim($line[0]); // This is actually the position name
                        $company = trim($line[2]);
                        
                        // Find the role by SAP role name (second column)
                        $role = SAPRoles::where('name', $sapRoleName)->first();
                        
                        if ($role) {
                            return [
                                'role_id' => $role->id,
                                'name' => $permissionName, // This is the position name
                                'company' => $company,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ];
                        }
                        
                        return null;
                    })->filter()->toArray());
                });
        } else {
            // Fallback to hardcoded data if CSV file doesn't exist
            $this->command->info('CSV file not found. Using fallback data.');
            
            // Create some basic permissions for existing roles
            $roles = SAPRoles::all();
            
            foreach ($roles as $role) {
                SAPPermission::create([
                    'role_id' => $role->id,
                    'name' => 'Z:SA_COMMON_ROLE_ALL',
                    'company' => 'MIESCOR',
                ]);
            }
        }
    }
} 