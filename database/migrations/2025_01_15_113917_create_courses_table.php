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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->nullable();
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('category_id')->nullable();
            $table->string('subcategory_id')->nullable();
            $table->string('region')->nullable();
            $table->string('type')->nullable();
            $table->string('status')->nullable();
            $table->string('heading')->nullable();
            $table->string('short_description')->nullable();
            $table->string('course_price')->nullable();
            $table->string('course_discount_price')->nullable();
            $table->string('course_include')->nullable();
            $table->string('duration')->nullable();
            $table->string('study')->nullable();
            $table->string('requirements')->nullable();
            $table->string('certificate')->nullable();
            $table->string('enrolled')->nullable();
            $table->string('rating')->nullable();
            $table->string('redirect_url')->nullable();
            $table->string('slug')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::disableForeignKeyConstraints(); // Disable foreign key checks
    Schema::dropIfExists('courses');
    Schema::enableForeignKeyConstraints(); // Re-enable foreign key checks
}

};
