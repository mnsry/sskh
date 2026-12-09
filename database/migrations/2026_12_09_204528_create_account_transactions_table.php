
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('account_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('account_id')
                ->constrained('accounts')
                ->restrictOnDelete();

            $table->foreignId('payment_id')
                ->nullable()
                ->constrained('payments')
                ->restrictOnDelete();

            $table->foreignId('expense_id')
                ->nullable()
                ->constrained('expenses')
                ->restrictOnDelete();

            $table->string('transaction_code')->unique();

            $table->string('transaction_type');

            $table->decimal('amount', 15, 2);

            $table->char('currency', 3)->default('IRR');

            $table->decimal('balance_before', 15, 2)->default(0);

            $table->decimal('balance_after', 15, 2)->default(0);

            $table->timestamp('transaction_at');

            $table->text('description')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();

            $table->index(['account_id', 'transaction_at']);
            $table->index(['transaction_type', 'transaction_at']);
            $table->index('payment_id');
            $table->index('expense_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('account_transactions');
    }
};
