<?php

namespace Database\Seeders;

use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample visits across different months
        $visits = [];
        
        // Patient IDs (assuming we have 5 patients with IDs 1-5)
        $patientIds = [1, 2, 3, 4, 5];
        
        // Create visits for the last 6 months
        for ($month = 5; $month >= 0; $month--) {
            $date = now()->subMonths($month);
            
            // Create 3-8 visits per month
            $visitsPerMonth = rand(3, 8);
            
            for ($i = 0; $i < $visitsPerMonth; $i++) {
                $visitDate = $date->copy()->addDays(rand(0, 27)); // Random day in the month
                
                $visits[] = [
                    'patient_id' => $patientIds[array_rand($patientIds)],
                    'visit_date' => $visitDate,
                    'illness_description' => 'Sample illness description',
                    'is_homeopathy' => (bool)rand(0, 1),
                    'is_phlebotomy' => (bool)rand(0, 1),
                    'is_injected_bottle' => (bool)rand(0, 1),
                    'created_at' => $visitDate,
                    'updated_at' => $visitDate,
                ];
            }
        }
        
        DB::table('visits')->insert($visits);
    }
}