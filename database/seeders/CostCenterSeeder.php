<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CostCenterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            // Check if the CSV file exists
        $csvPath = database_path('seeders\Data\costcenter.csv');
        
        if (file_exists($csvPath)) {
            // Read from CSV file using LazyCollection
            DB::disableQueryLog();
            LazyCollection::make(function () use ($csvPath) {
                $file = fopen($csvPath, 'r');
                // Skip the header row
                fgetcsv($file, 4096);
                while (($line = fgetcsv($file, 4096)) !== false) {
                    yield $line;
                }
                fclose($file);
            })
                ->chunk(1000)
                ->each(function ($lines) {
                    DB::table('cost_centers')->insert($lines->map(function ($line) {
                        return [
                            'id' => trim($line[0]),
                            'costcenter_name' => trim($line[1]), 
                            'costcenter_desc' => trim($line[2]), 
                            'created_by' => auth()->user(),
                            'updated_by' => auth()->user(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    })->toArray());
                });
    }
        }
    }   
