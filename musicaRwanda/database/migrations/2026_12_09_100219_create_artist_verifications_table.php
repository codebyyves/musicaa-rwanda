<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artist_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('method'); // youtube_oauth|youtube_bio_code|spotify_link|manual_review
            $table->string('youtube_channel_id')->nullable();
            $table->string('spotify_artist_id')->nullable();
            $table->string('verification_code')->nullable();
            $table->string('evidence_url')->nullable();
            $table->string('status')->default('pending'); // pending|verified|rejected
            $table->text('notes')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['method', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artist_verifications');
    }
};
