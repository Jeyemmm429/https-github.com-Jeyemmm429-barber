<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Drop the old foreign key constraint to barbers
            $table->dropForeign(['barber_id']);
            
            // Add new foreign key constraint to users table
            $table->foreign('barber_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Drop the new foreign key
            $table->dropForeign(['barber_id']);
            
            // Restore the old foreign key to barbers
            $table->foreign('barber_id')->references('id')->on('barbers')->cascadeOnDelete();
        });
    }
};
