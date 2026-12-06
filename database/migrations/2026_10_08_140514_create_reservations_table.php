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
    Schema::create('reservations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')
            ->constrained('users')
            ->restrictOnDelete();

        $table->foreignId('food_listing_id')
            ->constrained('food_listings')
            ->restrictOnDelete();

        $table->unsignedInteger('quantity');

        $table->decimal('total_price', 8, 2);

        $table->string('status', 20)
            ->default('pending');

        $table->timestamp('reserved_at');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('reservations');
}
};
