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
        Schema::create('qualifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('poster', 500)->nullable(); // local uploaded image path
            $table->string('poster_url', 500)->nullable(); // external image URL fallback
            $table->string('badge')->nullable(); // e.g. 🏖️ NATIONAL TOUR, ✈️ INTERNATIONAL RETREAT, 🏆 STAGE RECOGNITION
            $table->string('rewards', 500)->nullable(); // e.g. Free 3D/2N 5-Star Stay + Flights + Trophy
            $table->string('target_criteria')->nullable(); // e.g. Achieve ₹50,000 Direct Commission
            $table->decimal('target_amount', 12, 2)->nullable(); // e.g. 50000.00
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable(); // deadline
            $table->text('description')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qualifications');
    }
};
