<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_issues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('project_task_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->string('issue_type')->default('issue');

            $table->string('title');
            $table->longText('description');

            $table->string('severity')->default('medium');
            $table->string('status')->default('open');

            $table->timestamp('identified_at')->useCurrent();
            $table->date('due_date')->nullable();
            $table->timestamp('resolved_at')->nullable();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->longText('resolution')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'issue_type']);
            $table->index('assigned_to');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_issues');
    }
};