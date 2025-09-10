<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Violation;

class ViolationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $violations = [
            ['name' => 'No Parking', 'price' => 500.00, 'is_checklist' => true],
            ['name' => 'Reckless Driving', 'price' => 1500.00, 'is_checklist' => true],
            ['name' => 'Disregarding Traffic Light', 'price' => 1000.00, 'is_checklist' => true],
            ['name' => 'Driving Without License', 'price' => 2000.00, 'is_checklist' => true],
            ['name' => 'Obstruction of Road', 'price' => 800.00, 'is_checklist' => true],
        ];

        foreach ($violations as $violation) {
            Violation::create($violation);
        }
    }
}
