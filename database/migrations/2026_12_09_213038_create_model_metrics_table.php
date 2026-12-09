
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('model_metrics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('model_version_id')
                ->constrained('model_versions')
                ->cascadeOnDelete();

            $table->string('metric_name');
            $table->decimal('metric_value', 20, 8);

            $table->string('evaluation_type')->nullable();
            $table->string('dataset_split')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamp('evaluated_at')->nullable();

            $table->timestamps();

            $table->index(
                ['model_version_id', 'metric_name'],
                'model_metrics_version_metric_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_metrics');
    }
};
