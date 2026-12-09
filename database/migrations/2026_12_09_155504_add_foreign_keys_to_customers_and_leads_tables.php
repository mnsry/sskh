<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('customer_type_id')
                ->references('id')
                ->on('customer_types')
                ->restrictOnDelete();

            $table->foreign('customer_source_id')
                ->references('id')
                ->on('customer_sources')
                ->nullOnDelete();

            $table->foreign('company_id')
                ->references('id')
                ->on('companies')
                ->nullOnDelete();
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('lead_source_id')
                ->references('id')
                ->on('lead_sources')
                ->nullOnDelete();

            $table->foreign('lead_status_id')
                ->references('id')
                ->on('lead_statuses')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['lead_source_id']);
            $table->dropForeign(['lead_status_id']);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign(['customer_type_id']);
            $table->dropForeign(['customer_source_id']);
            $table->dropForeign(['company_id']);
        });
    }
};