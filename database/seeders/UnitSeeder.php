<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'kg',
            'g',
            'packets',
            'meals',
            'plates',
            'servings',
            'boxes',
            'Packet',
            'Metric ton',
        ];

        foreach ($units as $unit) {
            DB::table('units')->updateOrInsert([
                'name' => $unit,
            ]);
        }
    }
}
