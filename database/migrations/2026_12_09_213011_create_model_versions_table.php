
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('algorithm_id')
                ->constrained('algorithms')
                ->restrictOnDelete();

            $table->foreignId('dataset_id')
                ->nullable()
                ->constrained('datasets')
                ->nullOnDelete();

            $table->foreignId('analysis_run_id')
                ->nullable()
                ->constrained('analysis_runs')
                ->nullOnDelete();

            $table->string('version');
            $table->string('name')->nullable();

            $table->string('status')->default('training');

            $table->string('artifact_path')->nullable();

            $table->json('training_config')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamp('trained_at')->nullable();
            $table->timestamp('deployed_at')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                ['algorithm_id', 'version'],
                'model_versions_algorithm_version_unique'
            );

            $table->index(['dataset_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_versions');
    }
};
