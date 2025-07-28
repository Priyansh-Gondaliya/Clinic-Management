<?php

namespace Database\Seeders;

use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample medicines
        $medicines = [
            [
                'name' => 'Paracetamol',
                'type' => 'tablet',
                'stock_quantity' => 100,
                'ordered_date' => now()->subMonth(),
                'expiry_date' => now()->addYear(),
                'supplier_name' => 'ABC Pharmaceuticals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amoxicillin',
                'type' => 'tablet',
                'stock_quantity' => 80,
                'ordered_date' => now()->subMonth(),
                'expiry_date' => now()->addYear(),
                'supplier_name' => 'XYZ Pharmaceuticals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ibuprofen',
                'type' => 'tablet',
                'stock_quantity' => 120,
                'ordered_date' => now()->subMonth(),
                'expiry_date' => now()->addYear(),
                'supplier_name' => 'ABC Pharmaceuticals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cetirizine',
                'type' => 'tablet',
                'stock_quantity' => 90,
                'ordered_date' => now()->subMonth(),
                'expiry_date' => now()->addYear(),
                'supplier_name' => 'XYZ Pharmaceuticals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Omeprazole',
                'type' => 'syrup',
                'stock_quantity' => 70,
                'ordered_date' => now()->subMonth(),
                'expiry_date' => now()->addYear(),
                'supplier_name' => 'ABC Pharmaceuticals',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('medicines')->insert($medicines);
    }
}