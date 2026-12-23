<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['A1', 2], ['A2', 2], ['A3', 4], ['B1', 4], ['B2', 6]] as [$no, $cap]) {
            RestaurantTable::firstOrCreate(['table_number' => $no], ['capacity' => $cap, 'status' => 'available']);
        }
    }
}
