
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analysis_runs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->restrictOnDelete();

            $table->foreignId('algorithm_id')
                ->nullable()
                ->constrained('algorithms')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('name')->nullable();
            $table->string('run_type')->default('analysis');
            $table->string('status')->default('pending');

            $table->json('parameters')->nullable();
            $table->json('result_summary')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->longText('error_message')->nullable();

            $table->timestamps();

            $table->index(['dataset_id', 'status']);
            $table->index(['algorithm_id', 'run_type']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analysis_runs');
    }
};
