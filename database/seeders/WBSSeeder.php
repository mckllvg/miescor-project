<?php

namespace Database\Seeders;

use App\Models\WBS;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class WBSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
     public function run(): void
    {
        // Check if the CSV file exists
        $csvPath = database_path('seeders\Data\wbs.csv');
        
        if (file_exists($csvPath)) {
            // Read from CSV file using LazyCollection
            DB::disableQueryLog();
            LazyCollection::make(function () use ($csvPath) {
                $file = fopen($csvPath, 'r');
                // Skip the header row
                fgetcsv($file, 4096);
                while (($line = fgetcsv($file, 4096)) !== false) {
                    $dataString = implode(',', $line);
                    $row = explode(',', $dataString);
                    yield $row;
                }
                fclose($file);
            })
                ->chunk(1000)
                ->each(function ($lines) {
                    DB::table('w_b_s')->insert($lines->map(function ($line) {
                        return [
                            'project_name' => trim($line[0]), 
                            'project_desc' => trim($line[1]), 
                            'wbs' => trim($line[2]), 
                            'created_at' => now(),
                            'updated_at' => now(),
                            'created_by' => auth()->user(),
                            'updated_by' => auth()->user(),

                        ];
                    })->toArray());
                });
    
        }
    }
}
