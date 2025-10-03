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
        Schema::create('privacy_policies', function (Blueprint $table) {
            $table->id();
            $table->string('term_and_condition_heading_one')->nullable();
            $table->text('term_and_condition_description_one')->nullable();
            $table->string('term_and_condition_heading_two')->nullable();
            $table->text('term_and_condition_description_two')->nullable();
            $table->string('term_and_condition_heading_three')->nullable();
            $table->text('term_and_condition_description_three')->nullable();
            $table->string('privacy_policy_heading_one')->nullable();
            $table->text('privacy_policy_description_one')->nullable();
            $table->string('privacy_policy_heading_two')->nullable();
            $table->text('privacy_policy_description_two')->nullable();
            $table->string('privacy_policy_heading_three')->nullable();
            $table->text('privacy_policy_description_three')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('privacy_policies');
    }
};
