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
        Schema::create('rescue_missions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->enum('category', ['emergency', 'medicine', 'facilities']);
            $table->integer('target_amount');
            $table->integer('raised_amount')->default(0);
            $table->string('image_url')->nullable();
            $table->enum('status', ['active', 'completed'])->default('active');
            $table->timestamps();
        });
    //     Schema::table('donations', function (Blueprint $table) {
    //          $table->foreignId('rescue_mission_id')->after('phone')->nullable()->constrained()
    //   ->nullOnDelete();
    //     });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rescue_missions');
    }
};
