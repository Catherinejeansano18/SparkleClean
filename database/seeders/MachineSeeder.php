<?php

namespace Database\Seeders;

use App\Models\Machine;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MachineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed exactly 10 machines: 5 units (Washer + Dryer each).
        $machines = [];

        for ($unit = 1; $unit <= 5; $unit++) {
            $machines[] = [
                'name' => "Washer {$unit}",
                'status' => 'Available',
                'unit_id' => $unit,
            ];

            $machines[] = [
                'name' => "Dryer {$unit}",
                'status' => 'Available',
                'unit_id' => $unit,
            ];
        }

        // Keep seeder idempotent.
        foreach ($machines as $machine) {
            Machine::updateOrCreate(
                ['name' => $machine['name']],
                [
                    'status' => $machine['status'],
                    'unit_id' => $machine['unit_id'],
                ]
            );
        }
    }
}

