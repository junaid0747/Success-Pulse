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
        Schema::create('module_category_subcategory_pivot', function (Blueprint $table) {
            $table->id();
            $table->morphs('module'); // This creates module_id (BIGINT UNSIGNED) and module_type (VARCHAR)
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('sub_category_id')->constrained()->onDelete('cascade');
            $table->string('type'); // Storing type like "Interview", "Blog", etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_category_subcategory_pivot');
    }
};
