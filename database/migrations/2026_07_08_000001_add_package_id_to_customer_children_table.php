<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customer_children')) {
            return;
        }

        Schema::table('customer_children', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_children', 'package_id')) {
                $table->foreignId('package_id')->nullable()->after('type')->constrained('packages')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('customer_children') || ! Schema::hasColumn('customer_children', 'package_id')) {
            return;
        }

        Schema::table('customer_children', function (Blueprint $table) {
            $table->dropConstrainedForeignId('package_id');
        });
    }
};
