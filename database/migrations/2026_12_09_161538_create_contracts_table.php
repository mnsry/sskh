<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('quotation_id')
                ->nullable()
                ->constrained('quotations')
                ->restrictOnDelete();

            $table->string('contract_code')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('contract_type')->default('general');
            $table->string('status')->default('draft');

            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->timestamp('signed_at')->nullable();

            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('currency', 3)->default('IRR');

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['start_date', 'end_date']);
            $table->index('quotation_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};