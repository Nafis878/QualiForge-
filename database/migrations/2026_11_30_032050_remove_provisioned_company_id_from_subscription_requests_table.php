<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('subscription_requests', 'provisioned_company_id')) {
            return;
        }

        Schema::table('subscription_requests', function (Blueprint $table) {
            $table->dropForeign(['provisioned_company_id']);
            $table->dropUnique(['provisioned_company_id']);
            $table->dropColumn('provisioned_company_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('subscription_requests', 'provisioned_company_id')) {
            return;
        }

        Schema::table('subscription_requests', function (Blueprint $table) {
            $table->foreignId('provisioned_company_id')
                ->nullable()
                ->unique()
                ->constrained('companies')
                ->restrictOnDelete();
        });
    }
};
