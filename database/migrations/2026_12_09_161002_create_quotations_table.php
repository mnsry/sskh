<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('project_request_id')
                ->nullable()
                ->constrained('project_requests')
                ->restrictOnDelete();

            $table->unsignedBigInteger('quotation_status_id')->nullable();

            $table->string('quotation_code')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('currency', 3)->default('IRR');

            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->timestamp('issued_at');
            $table->timestamp('valid_until')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'issued_at']);
            $table->index('project_request_id');
            $table->index('quotation_status_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};