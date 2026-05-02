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
        Schema::create('stories', function (Blueprint $table) {
            $table->id();
          $table->string('title');
    $table->text('description')->nullable();
    $table->string('image')->nullable();
    $table->string('video_url')->nullable();
    $table->enum('type', ['image', 'video'])->default('image');
    $table->integer('duration')->default(5);
    $table->boolean('is_active')->default(true);
    $table->timestamp('expires_at')->nullable();
    $table->unsignedBigInteger('user_id');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};
