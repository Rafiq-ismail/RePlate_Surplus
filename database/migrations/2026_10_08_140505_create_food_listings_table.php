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
    Schema::create('food_listings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('vendor_id')
            ->constrained('vendors')
            ->cascadeOnDelete();

        $table->foreignId('category_id')
            ->constrained('food_categories')
            ->restrictOnDelete();

        $table->string('food_name', 150);
        $table->text('description')->nullable();

        $table->decimal('original_price', 8, 2);
        $table->decimal('discounted_price', 8, 2);

        $table->unsignedInteger('quantity');

        $table->dateTime('pickup_deadline');

        $table->string('status', 20)
            ->default('available');

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('food_listings');
}
};
