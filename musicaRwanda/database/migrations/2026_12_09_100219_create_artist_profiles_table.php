<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('stage_name')->unique();
            $table->string('city')->default('Kigali');
            $table->string('primary_genre')->nullable();
            $table->string('verification_status')->default('none'); // none|pending|verified|rejected
            $table->timestamp('verified_at')->nullable();
            $table->string('youtube_channel_url')->nullable();
            $table->string('spotify_artist_url')->nullable();
            $table->timestamps();

            $table->unique('user_id');
            $table->index('verification_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_profiles');
    }
};
