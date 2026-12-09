<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('lead_id')
                ->nullable()
                ->constrained('leads')
                ->restrictOnDelete();

            $table->string('request_code')->unique();

            $table->string('title');
            $table->longText('description')->nullable();

            $table->string('status')->default('pending');
            $table->string('priority')->default('normal');

            $table->timestamp('requested_at');
            $table->timestamp('reviewed_at')->nullable();

            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'status']);
            $table->index(['lead_id', 'status']);
            $table->index(['status', 'priority']);
            $table->index('requested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_requests');
    }
};