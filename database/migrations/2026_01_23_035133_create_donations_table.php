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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('amount');
            $table->string('email');
            $table->string('phone');
            // $table->foreignId('rescue_mission_id')->nullable()->constrained()->nullOnDelete();
            // $table->string('purpose');
            $table->enum('purpose', ['Food & Nutrition', 'Medical Care', 'Habitat Construction', 'General Fund', 'Other'])->default('General Fund');
            $table->text('image')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
