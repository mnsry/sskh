<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_requirements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_request_id')
                ->nullable()
                ->constrained('project_requests')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('project_id')->nullable();

            $table->string('title');
            $table->string('category')->nullable();

            $table->longText('description')->nullable();

            $table->string('value')->nullable();
            $table->string('unit')->nullable();

            $table->boolean('is_mandatory')->default(true);
            $table->boolean('is_verified')->default(false);

            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_request_id', 'category']);
            $table->index('project_id');
            $table->index('is_verified');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_requirements');
    }
};