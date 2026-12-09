
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('model_version_id')
                ->constrained('model_versions')
                ->restrictOnDelete();

            $table->foreignId('analysis_run_id')
                ->nullable()
                ->constrained('analysis_runs')
                ->nullOnDelete();

            $table->string('prediction_type');
            $table->string('target_type')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();

            $table->json('input_data')->nullable();
            $table->json('output_data')->nullable();

            $table->text('predicted_value')->nullable();
            $table->string('predicted_class')->nullable();

            $table->decimal('confidence', 10, 8)->nullable();

            $table->string('status')->default('completed');

            $table->timestamp('predicted_at')->nullable();

            $table->timestamps();

            $table->index(['model_version_id', 'prediction_type']);
            $table->index(['target_type', 'target_id']);
            $table->index(['analysis_run_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('predictions');
    }
};
