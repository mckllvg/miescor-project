<?php

namespace Database\Seeders;

use App\Models\SAPRoles;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;

class SAPRolesSeeder extends Seeder
{
    public function run(): void
    {
        // Check if the CSV file exists
        $csvPath = database_path('seeders\Data\roles.csv');
        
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
                    DB::table('s_a_p_roles')->insert($lines->map(function ($line) {
                        return [
                            'name' => trim($line[0]),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    })->toArray());
                });
        } else {
            // Fallback to creating roles from positions if CSV file doesn't exist
            $this->command->info('CSV file not found. Creating roles from positions.');
            
            $positions = \App\Models\Position::all();
            
            foreach ($positions as $position) {
                SAPRoles::firstOrCreate([
                    'name' => $position->position
                ]);
            }
            
            $this->command->info('Created ' . $positions->count() . ' SAP roles from positions.');
        }
    }
} 