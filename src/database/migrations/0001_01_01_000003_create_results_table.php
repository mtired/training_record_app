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
        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exercise_type_id')->constrained()->restrictOnDelete();
            $table->dateTime('date');
            $table->unsignedInteger('set_count');
            $table->unsignedInteger('set_break_time');
            $table->unsignedInteger('training_total_time');
            $table->unsignedInteger('calories_burned');
            $table->string('picture_url', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('results');
    }
};