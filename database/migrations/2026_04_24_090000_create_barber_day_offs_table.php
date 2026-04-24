<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barber_day_offs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barber_id')->constrained('users')->cascadeOnDelete();
            $table->date('day_off_date');
            $table->timestamps();

            $table->unique(['barber_id', 'day_off_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barber_day_offs');
    }
};
