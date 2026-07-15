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
        Schema::create('laravel_native_assets', function (Blueprint $table) {
            $table->id();
            $table->string('original_path');
            $table->string('hero_path');
            $table->string('hero_small_path');
            $table->string('card_path');
            $table->string('contain_path');
            $table->string('thumbnail_path');
            $table->string('fallback_path');
            $table->text('placeholder_data_uri');
            $table->unsignedInteger('original_width');
            $table->unsignedInteger('original_height');
            $table->string('original_mime');
            $table->string('driver')->default('gd');
            $table->boolean('is_grayscale')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laravel_native_assets');
    }
};
