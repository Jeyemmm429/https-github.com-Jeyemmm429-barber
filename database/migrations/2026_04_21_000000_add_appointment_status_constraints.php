<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add check constraint to ensure status is one of the allowed values
        Schema::table('appointments', function (Blueprint $table) {
            // For MySQL, we can use a raw constraint
            // For other databases, this may need adjustment
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE appointments ADD CONSTRAINT status_check CHECK (status IN ('booked', 'completed', 'canceled'))");
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE appointments DROP CONSTRAINT status_check");
            }
        });
    }
};
