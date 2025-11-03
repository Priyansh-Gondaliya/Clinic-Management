<?php

namespace Database\Seeders;

use App\Models\Treatment;
use App\Models\Visit;
use App\Models\Medicine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TreatmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all visit IDs
        $visitIds = Visit::pluck('id')->toArray();
        
        // Get all medicine IDs
        $medicineIds = Medicine::pluck('id')->toArray();
        
        if (empty($visitIds) || empty($medicineIds)) {
            return; // No visits or medicines to create treatments for
        }
        
        $treatments = [];
        
        // Create 1-3 treatments for each visit
        foreach ($visitIds as $visitId) {
            $treatmentsCount = rand(1, 3);
            
            // Get random medicines for this visit (without duplicates)
            $visitMedicines = array_rand(array_flip($medicineIds), min($treatmentsCount, count($medicineIds)));
            if (!is_array($visitMedicines)) {
                $visitMedicines = [$visitMedicines];
            }
            
            foreach ($visitMedicines as $medicineId) {
                $treatments[] = [
                    'visit_id' => $visitId,
                    'medicine_id' => $medicineId,
                    'quantity_given' => rand(1, 5),
                    'dosage' => rand(1, 3) . ' tablet(s) ' . ['once', 'twice', 'thrice'][rand(0, 2)] . ' a day',
                    'duration_days' => rand(3, 10),
                    'type_of_treatment' => ['prescription', 'checkup', 'injection', 'dressing', 'other'][rand(0, 4)],
                    'treatment_notes' => 'Sample treatment notes',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        
        // For PostgreSQL/Supabase: Insert without disabling triggers (not allowed)
        // Instead, we'll insert directly without triggering model events
        if (DB::getDriverName() === 'pgsql') {
            // PostgreSQL: Just insert directly, skip trigger disabling
            DB::table('treatments')->insert($treatments);
        } else {
            // MySQL: Disable foreign key checks to avoid issues with stock reduction
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('treatments')->insert($treatments);
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}