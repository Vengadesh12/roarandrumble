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
        if (! Schema::hasTable('customers')) {
            return;
        }

        Schema::table('customers', function (Blueprint $table) {
            if (! Schema::hasColumn('customers', 'qr_code_path')) {
                $table->string('qr_code_path')->nullable()->after('qr_token');
            }
            if (! Schema::hasColumn('customers', 'qr_generated_at')) {
                $table->timestamp('qr_generated_at')->nullable()->after('qr_code_path');
            }
            if (! Schema::hasColumn('customers', 'qr_expired_at')) {
                $table->timestamp('qr_expired_at')->nullable()->after('qr_generated_at');
            }
            if (! Schema::hasColumn('customers', 'qr_is_expired')) {
                $table->boolean('qr_is_expired')->default(false)->after('qr_expired_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            //
        });
    }
};
