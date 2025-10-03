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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->string('image')->nullable();
            $table->string('image_alt')->nullable();
            $table->string('category_id')->nullable();
            $table->string('subcategory_id')->nullable();
            $table->string('title')->nullable();
            $table->string('slug')->unique();
            $table->string('type')->nullable();
            $table->string('region')->nullable();
            $table->string('video_link')->nullable();
            $table->integer('views')->default(0);
            $table->integer('likes')->default(0);
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->text('short_content')->nullable();
            $table->text('content_one')->nullable();
            $table->text('content_two')->nullable();
            $table->text('content_image_one')->nullable();
            $table->text('content_image_two')->nullable();
            $table->text('content_image_one_alt')->nullable();
            $table->text('content_image_two_alt')->nullable();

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
        Schema::dropIfExists('blogs');
    }
};
