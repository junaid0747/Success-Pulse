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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('main_heading_one')->nullable();
            $table->string('main_heading_two')->nullable();
            $table->string('main_description')->nullable();
            $table->string('industries_heading_one')->nullable();
            $table->string('industries_heading_two')->nullable();
            $table->string('industries_description')->nullable();
            $table->string('our_community_heading_one')->nullable();
            $table->string('our_community_heading_two')->nullable();
            $table->string('our_community_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
