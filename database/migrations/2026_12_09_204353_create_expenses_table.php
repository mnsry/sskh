
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->restrictOnDelete();

            $table->foreignId('supplier_id')
                ->nullable()
                ->constrained('suppliers')
                ->restrictOnDelete();

            $table->foreignId('expense_category_id')
                ->nullable();

            $table->string('expense_code')->unique();

            $table->string('title');

            $table->text('description')->nullable();

            $table->decimal('amount', 15, 2);

            $table->decimal('tax_amount', 15, 2)->default(0);

            $table->decimal('total_amount', 15, 2);

            $table->char('currency', 3)->default('IRR');

            $table->date('expense_date');

            $table->string('status')->default('pending');

            $table->string('reference_number')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'expense_date']);
            $table->index(['supplier_id', 'status']);
            $table->index('expense_category_id');
            $table->index(['status', 'expense_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
