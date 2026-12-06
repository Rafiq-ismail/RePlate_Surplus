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
    Schema::create('pickups', function (Blueprint $table) {
        $table->id();

        $table->foreignId('reservation_id')
            ->unique()
            ->constrained('reservations')
            ->cascadeOnDelete();

        $table->timestamp('collected_at');

        $table->string('verification_code', 50)
            ->unique();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('pickups');
}
};
