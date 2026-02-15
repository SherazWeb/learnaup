<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('live_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('expert_id')->constrained('users'); 
            $table->string('title');
            $table->text('description')->nullable();
            $table->dateTime('scheduled_for');
            $table->boolean('is_active')->default(false);
            $table->string('youtube_url');
            $table->string('youtube_video_id'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('live_sessions');
    }
};
