<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('staffs')) {
            Schema::create('staffs', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('mobile', 20)->nullable();
                $table->string('email')->unique();
                $table->string('username')->unique();
                $table->string('password');
                $table->string('role')->default('staff');
                $table->string('status')->default('active');
                $table->timestamp('last_login_at')->nullable();
                $table->rememberToken();
                $table->timestamps();
            });
        }

        $this->addCreatedBy('customers');
        $this->addCreatedBy('play_bills');
        $this->addCreatedBy('sessions_manage');
    }

    public function down(): void
    {
        $this->dropCreatedBy('sessions_manage');
        $this->dropCreatedBy('play_bills');
        $this->dropCreatedBy('customers');

        Schema::dropIfExists('staffs');
    }

    private function addCreatedBy(string $tableName): void
    {
        if (! Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'created_by')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) {
            $table->foreignId('created_by')
                ->nullable()
                ->after('id')
                ->constrained('staffs')
                ->nullOnDelete();
        });
    }

    private function dropCreatedBy(string $tableName): void
    {
        if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'created_by')) {
            return;
        }

        Schema::table($tableName, function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
        });
    }
};
