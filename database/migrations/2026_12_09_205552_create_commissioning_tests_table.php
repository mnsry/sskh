
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissioning_tests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->foreignId('equipment_instance_id')
                ->nullable()
                ->constrained('equipment_instances')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('test_type')->default('other');
            $table->text('description')->nullable();

            $table->text('test_procedure')->nullable();
            $table->text('expected_result')->nullable();
            $table->text('actual_result')->nullable();

            $table->string('status')->default('pending');
            $table->text('failure_reason')->nullable();
            $table->text('corrective_action')->nullable();

            $table->timestamp('tested_at')->nullable();

            $table->foreignId('tested_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'test_type']);
            $table->index('tested_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commissioning_tests');
    }
};
