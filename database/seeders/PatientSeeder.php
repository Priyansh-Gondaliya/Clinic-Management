<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample patients
        $patients = [
            [
                'name' => 'John Doe',
                'age' => 35,
                'gender' => 'male',
                'contact' => '1234567890',
                'address' => '123 Main St',
                'is_paid' => rand(0, 1),
                'is_regular' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Jane Smith',
                'age' => 28,
                'gender' => 'female',
                'contact' => '9876543210',
                'address' => '456 Oak Ave',
                'is_paid' => rand(0, 1),
                'is_regular' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Robert Johnson',
                'age' => 42,
                'gender' => 'male',
                'contact' => '5551234567',
                'address' => '789 Pine Rd',
                'is_paid' => rand(0, 1),
                'is_regular' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emily Davis',
                'age' => 31,
                'gender' => 'female',
                'contact' => '7778889999',
                'address' => '321 Elm St',
                'is_paid' => rand(0, 1),
                'is_regular' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Michael Wilson',
                'age' => 45,
                'gender' => 'male',
                'contact' => '4445556666',
                'address' => '654 Maple Ave',
                'is_paid' => rand(0, 1),
                'is_regular' => rand(0, 1),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('patients')->insert($patients);
    }
}