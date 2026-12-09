<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->foreignId('project_stage_id')
                ->nullable()
                ->constrained('project_stages')
                ->nullOnDelete();

            $table->foreignId('project_task_id')
                ->nullable()
                ->constrained('project_tasks')
                ->nullOnDelete();

            $table->string('title');
            $table->string('document_type')->default('other');

            $table->string('file_path');
            $table->string('original_name');

            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->string('version')->default('1.0');

            $table->text('description')->nullable();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'document_type']);
            $table->index('project_stage_id');
            $table->index('project_task_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_documents');
    }
};