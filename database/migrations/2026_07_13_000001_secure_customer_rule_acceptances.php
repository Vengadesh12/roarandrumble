<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('customer_rule_acceptances')) {
            return;
        }

        Schema::table('customer_rule_acceptances', function (Blueprint $table) {
            if (! Schema::hasColumn('customer_rule_acceptances', 'otp_hash')) {
                $table->string('otp_hash')->nullable()->after('otp');
            }

            if (! Schema::hasColumn('customer_rule_acceptances', 'failed_attempts')) {
                $table->unsignedTinyInteger('failed_attempts')->default(0)->after('otp_hash');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('customer_rule_acceptances')) {
            return;
        }

        Schema::table('customer_rule_acceptances', function (Blueprint $table) {
            $columns = array_filter(
                ['otp_hash', 'failed_attempts'],
                fn (string $column) => Schema::hasColumn('customer_rule_acceptances', $column)
            );

            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
