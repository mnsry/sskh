
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_satisfaction', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->nullOnDelete();

            $table->foreignId('submitted_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->unsignedTinyInteger('overall_score');
            $table->unsignedTinyInteger('quality_score')->nullable();
            $table->unsignedTinyInteger('delivery_score')->nullable();
            $table->unsignedTinyInteger('support_score')->nullable();
            $table->unsignedTinyInteger('communication_score')->nullable();

            $table->text('comments')->nullable();
            $table->text('improvement_suggestions')->nullable();

            $table->timestamp('evaluated_at')->nullable();

            $table->timestamps();

            $table->index(['customer_id', 'evaluated_at']);
            $table->index(['project_id', 'evaluated_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_satisfaction');
    }
};
