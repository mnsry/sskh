<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('project_stage_id')
                ->nullable()
                ->constrained('project_stages')
                ->nullOnDelete();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->string('title');
            $table->text('description')->nullable();

            $table->string('status')->default('pending');
            $table->string('priority')->default('normal');

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->unsignedInteger('sort_order')->default(0);

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['project_stage_id', 'status']);
            $table->index('parent_id');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};