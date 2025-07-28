<?php

namespace Database\Seeders;

use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all visit IDs
        $visitIds = Visit::pluck('id')->toArray();
        
        if (empty($visitIds)) {
            return; // No visits to create payments for
        }
        
        $payments = [];
        
        // Create a payment for each visit
        foreach ($visitIds as $visitId) {
            $totalCharge = rand(500, 2000);
            $isPaid = (bool)rand(0, 1);
            $amountPaid = $isPaid ? $totalCharge : rand(0, $totalCharge);
            
            $payments[] = [
                'visit_id' => $visitId,
                'total_charge' => $totalCharge,
                'amount_paid' => $amountPaid,
                'is_paid' => $isPaid,
                'payment_method' => ['cash', 'card', 'upi'][rand(0, 2)],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        DB::table('payments')->insert($payments);
    }
}