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
        Schema::create('saved_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained()->cascadeOnDelete();
            $table->string('unsplash_id');
            $table->text('image_url');
            $table->text('thumb_url');
            $table->text('alt')->nullable();
            $table->string('color', 9)->nullable();
            $table->string('photographer_name');
            $table->text('photographer_url');
            $table->text('photo_url');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['board_id', 'unsplash_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('saved_photos');
    }
};
