<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ensure a `users` table exists with the columns the attendance module
     * relies on. The base schema for this project is normally imported from a
     * MySQL dump, so this migration is written to be idempotent: it creates the
     * table only when missing and backfills any columns that are absent.
     */
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('mobile')->nullable();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->string('role')->default('employee');
                $table->string('status')->default('active');
                $table->string('profile_image')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('employee');
            }

            if (! Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active');
            }

            if (! Schema::hasColumn('users', 'mobile')) {
                $table->string('mobile')->nullable();
            }

            if (! Schema::hasColumn('users', 'profile_image')) {
                $table->string('profile_image')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Intentionally left as a no-op: the users table predates this module
        // and may be shared with the rest of the application.
    }
};
