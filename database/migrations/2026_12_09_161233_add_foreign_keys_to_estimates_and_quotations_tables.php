<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('estimate_items', function (Blueprint $table) {
            $table->foreign('cost_category_id')
                ->references('id')
                ->on('cost_categories')
                ->restrictOnDelete();
        });

        Schema::table('quotations', function (Blueprint $table) {
            $table->foreign('quotation_status_id')
                ->references('id')
                ->on('quotation_statuses')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropForeign(['quotation_status_id']);
        });

        Schema::table('estimate_items', function (Blueprint $table) {
            $table->dropForeign(['cost_category_id']);
        });
    }
};