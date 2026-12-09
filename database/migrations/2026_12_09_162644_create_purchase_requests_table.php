<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->restrictOnDelete();

            $table->string('request_code')->unique();

            $table->string('title');
            $table->longText('description')->nullable();

            $table->string('priority')->default('normal');
            $table->string('status')->default('pending');

            $table->timestamp('requested_at')->useCurrent();
            $table->date('required_at')->nullable();

            $table->foreignId('requested_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['status', 'priority']);
            $table->index('requested_at');
            $table->index('required_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};