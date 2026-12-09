
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign('invoice_status_id')
                ->references('id')
                ->on('invoice_statuses')
                ->restrictOnDelete();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreign('payment_method_id')
                ->references('id')
                ->on('payment_methods')
                ->restrictOnDelete();
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->foreign('expense_category_id')
                ->references('id')
                ->on('expense_categories')
                ->restrictOnDelete();
        });

        Schema::table('invoice_items', function (Blueprint $table) {
            $table->foreignId('tax_rate_id')
                ->nullable()
                ->after('tax_rate')
                ->constrained('tax_rates')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropForeign(['tax_rate_id']);
            $table->dropColumn('tax_rate_id');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['expense_category_id']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['payment_method_id']);
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['invoice_status_id']);
        });
    }
};
