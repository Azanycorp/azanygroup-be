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
        Schema::create('our_services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255);
            $table->string('slug')->unique();
            $table->string('visibility', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('intro')->nullable();
            $table->text('highlighted_word')->nullable();
            $table->text('eye_brow')->nullable();
            $table->string('icon')->nullable();
            $table->string('headline')->nullable();
            $table->string('heading')->nullable();
            $table->text('hero_image')->nullable();
            $table->text('social_image')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_description')->nullable();
            $table->string('button_label')->nullable();
            $table->string('button_link')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('our_services');
    }
};
