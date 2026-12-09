<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_request_id')
                ->constrained('project_requests')
                ->cascadeOnDelete();

            $table->foreignId('request_question_id')
                ->constrained('request_questions')
                ->restrictOnDelete();

            $table->longText('answer')->nullable();
            $table->json('answer_data')->nullable();

            $table->foreignId('answered_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('answered_at')->nullable();

            $table->timestamps();

            $table->unique([
                'project_request_id',
                'request_question_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_answers');
    }
};
