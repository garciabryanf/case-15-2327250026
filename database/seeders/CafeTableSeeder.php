<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use Illuminate\Database\Seeder;

class CafeTableSeeder extends Seeder
{
    public function run(): void
    {
        $capacities = [
            'A1' => 2,
            'A2' => 2,
            'B1' => 4,
            'B2' => 4,
            'C1' => 6,
            'C2' => 8,
        ];

        foreach ($capacities as $code => $capacity) {
            CafeTable::firstOrCreate(['code' => $code], ['capacity' => $capacity]);
        }
    }
}
