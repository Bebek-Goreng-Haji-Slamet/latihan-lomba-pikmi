<?php

// database/migrations/2026_03_12_000003_create_food_donations_table.php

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
        Schema::create('food_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('provider_name');
            $table->integer('quantity');
            $table->enum('status', ['Available', 'In Transit', 'Distributed'])->default('Available');
            $table->string('image_url')->nullable();
            $table->dateTime('expiry_time');
            $table->text('location');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_donations');
    }
};
