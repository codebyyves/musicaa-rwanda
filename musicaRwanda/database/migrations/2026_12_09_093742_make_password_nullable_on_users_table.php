<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite doesn't support altering columns easily; rebuild table for local/dev.
        if (DB::getDriverName() === 'sqlite') {
            Schema::disableForeignKeyConstraints();
            DB::statement('PRAGMA foreign_keys=OFF');

            Schema::create('users_new', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password')->nullable();
                $table->boolean('is_artist')->default(false);
                $table->string('stage_name')->nullable();
                $table->text('bio')->nullable();
                $table->string('city')->default('Kigali');
                $table->string('avatar_path')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });

            DB::statement('INSERT INTO users_new (id,name,email,email_verified_at,password,is_artist,stage_name,bio,city,avatar_path,remember_token,created_at,updated_at)
                SELECT id,name,email,email_verified_at,password,
                    COALESCE(is_artist,0),stage_name,bio,COALESCE(city,"Kigali"),avatar_path,remember_token,created_at,updated_at FROM users');

            Schema::drop('users');
            Schema::rename('users_new', 'users');

            DB::statement('PRAGMA foreign_keys=ON');
            Schema::enableForeignKeyConstraints();
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        // no-op for local safety
    }
};
