<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_artist')->default(false)->after('password');
            $table->string('stage_name')->nullable()->after('is_artist');
            $table->text('bio')->nullable()->after('stage_name');
            $table->string('city')->default('Kigali')->after('bio');
            $table->string('avatar_path')->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_artist', 'stage_name', 'bio', 'city', 'avatar_path']);
        });
    }
};
