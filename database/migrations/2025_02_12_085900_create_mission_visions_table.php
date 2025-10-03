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
        Schema::create('mission_visions', function (Blueprint $table) {
            $table->id();
            $table->string('mission')->nullable();
            $table->string('vision')->nullable();
            $table->string('core_values')->nullable();
            $table->string('future_recomendations')->nullable();
            $table->string('integrity')->nullable();
            $table->string('innovation')->nullable();
            $table->string('collaboration')->nullable();
            $table->string('excellence')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_visions');
    }
};
