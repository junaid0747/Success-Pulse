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
        Schema::create('related_items', function (Blueprint $table) {
            $table->id();
            $table->morphs('parent'); // Parent Model (e.g., Blogs, BusinessIdeas)
            $table->morphs('related'); // Related Model (e.g., Interviews, Blogs)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('related_items');
    }
};
