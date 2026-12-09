
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recommendations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('analysis_run_id')
                ->nullable()
                ->constrained('analysis_runs')
                ->nullOnDelete();

            $table->foreignId('prediction_id')
                ->nullable()
                ->constrained('predictions')
                ->nullOnDelete();

            $table->string('target_type')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();

            $table->string('recommendation_type');
            $table->string('title');
            $table->text('description')->nullable();

            $table->string('priority')->default('medium');
            $table->decimal('confidence', 10, 8)->nullable();

            $table->json('expected_impact')->nullable();
            $table->json('recommendation_data')->nullable();

            $table->string('status')->default('pending');

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('implemented_at')->nullable();

            $table->timestamps();

            $table->index(['target_type', 'target_id']);
            $table->index(['status', 'priority']);
            $table->index('analysis_run_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recommendations');
    }
};
