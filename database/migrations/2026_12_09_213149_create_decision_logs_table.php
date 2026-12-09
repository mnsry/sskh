
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decision_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recommendation_id')
                ->constrained('recommendations')
                ->restrictOnDelete();

            $table->foreignId('decided_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('decision');
            $table->text('reason')->nullable();

            $table->json('decision_data')->nullable();

            $table->timestamp('decided_at')->nullable();

            $table->string('outcome_status')->nullable();
            $table->json('outcome_data')->nullable();

            $table->text('outcome_notes')->nullable();
            $table->timestamp('evaluated_at')->nullable();

            $table->timestamps();

            $table->index(['recommendation_id', 'decision']);
            $table->index('outcome_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decision_logs');
    }
};
