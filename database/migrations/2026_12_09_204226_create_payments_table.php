
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('payment_method_id')
                ->nullable();

            $table->string('payment_code')->unique();

            $table->string('payment_type')->default('receipt');

            $table->decimal('amount', 15, 2);

            $table->char('currency', 3)->default('IRR');

            $table->string('status')->default('pending');

            $table->string('reference_number')->nullable();

            $table->string('tracking_code')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->text('description')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['payment_type', 'status']);
            $table->index('payment_method_id');
            $table->index('paid_at');
            $table->index('tracking_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
