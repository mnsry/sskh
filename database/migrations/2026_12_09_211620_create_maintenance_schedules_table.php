
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('maintenance_plan_id')
                ->constrained('maintenance_plans')
                ->cascadeOnDelete();

            $table->foreignId('service_visit_id')
                ->nullable()
                ->constrained('service_visits')
                ->nullOnDelete();

            $table->foreignId('assigned_to')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('scheduled_at');
            $table->dateTime('completed_at')->nullable();

            $table->string('status', 30)->default('pending');

            $table->text('description')->nullable();
            $table->text('result')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['maintenance_plan_id', 'status']);
            $table->index(['assigned_to', 'scheduled_at']);
            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_schedules');
    }
};
