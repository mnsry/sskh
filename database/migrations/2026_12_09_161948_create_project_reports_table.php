<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnDelete();

            $table->string('report_type')->default('daily');

            $table->string('title');
            $table->longText('description');

            $table->date('report_date');

            $table->unsignedTinyInteger('progress_percent')->default(0);

            $table->longText('work_done')->nullable();
            $table->longText('next_plan')->nullable();
            $table->longText('problems')->nullable();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'report_date']);
            $table->index(['project_id', 'report_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_reports');
    }
};