<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('contract_id')
                ->nullable()
                ->constrained('contracts')
                ->restrictOnDelete();

            $table->string('project_code')->unique();
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');
            $table->string('priority')->default('normal');

            $table->date('start_date')->nullable();
            $table->date('planned_end_date')->nullable();
            $table->date('actual_end_date')->nullable();

            $table->decimal('budget_amount', 15, 2)->default(0);
            $table->string('currency', 3)->default('IRR');

            $table->unsignedTinyInteger('progress_percent')->default(0);

            $table->foreignId('manager_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['contract_id', 'status']);
            $table->index(['start_date', 'planned_end_date']);
            $table->index('manager_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};