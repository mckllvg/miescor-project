<?php

namespace Database\Seeders;

use App\Models\Position;
use App\Models\SAPUsers;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SAPUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $csvPath = database_path('seeders\Data\sapusers.csv');
        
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
                    DB::table('sap_users')->insert($lines->map(function ($line) {
                        return [
                            'user_name' => $line[0],
                            'complete_name' => $line[1],
                            'cost_center' => $line[2],
                            'wbs' => $line[3],
                            'company' => $line[4],
                            'status' => $line[5] ?? 'active', 
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    })->toArray());
                });
    }

}
}
