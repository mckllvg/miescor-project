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
        $csvPath = database_path('seeders\Data\saproles.csv');
        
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
                        // Skip header row
                        if (trim($line[0]) === 'Role') {
                            return null;
                        }
                        
                        $roleId = (int)trim($line[0]); // Role column (position ID)
                        $permissionName = trim($line[1]); // Permissions column
                        $company = trim($line[2]); // Company column
                        
                        // Find the position by ID to get the position name
                        $position = \App\Models\Position::find($roleId);
                        
                        if ($position) {
                            return [
                                'role_id' => $roleId, // This will be the position ID
                                'name' => $permissionName, // This is the permission name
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