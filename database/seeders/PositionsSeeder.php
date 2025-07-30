<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\LazyCollection;
use Illuminate\Support\Facades\DB;

class PositionsSeeder extends Seeder
{
    public function run(): void
    {
        // Check if the CSV file exists
        $csvPath = database_path('seeders\Data\positions.csv');
        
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
                    DB::table('positions')->insert($lines->map(function ($line) {
                        return [
                            'id' => (int)trim($line[1]), // Position_ID
                            'position' => trim($line[0]), // Positions
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    })->toArray());
                });
        }
    }
}

