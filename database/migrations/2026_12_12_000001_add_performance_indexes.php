<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Indexes for the columns the app filters, sorts and joins on.
     * Data is small today; this keeps pages fast at 100-200 rows/day.
     */
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->index('name');
            $table->index('contact');
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->index('patient_id');
            $table->index('visit_date');
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->index('expiry_date');
            $table->index('stock_quantity');
        });

        Schema::table('treatments', function (Blueprint $table) {
            $table->index('visit_id');
            $table->index('medicine_id');
            $table->index('created_at');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('visit_id');
            $table->index('is_paid');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropIndex(['name']);
            $table->dropIndex(['contact']);
        });

        Schema::table('visits', function (Blueprint $table) {
            $table->dropIndex(['patient_id']);
            $table->dropIndex(['visit_date']);
        });

        Schema::table('medicines', function (Blueprint $table) {
            $table->dropIndex(['expiry_date']);
            $table->dropIndex(['stock_quantity']);
        });

        Schema::table('treatments', function (Blueprint $table) {
            $table->dropIndex(['visit_id']);
            $table->dropIndex(['medicine_id']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['visit_id']);
            $table->dropIndex(['is_paid']);
            $table->dropIndex(['created_at']);
        });
    }
};
