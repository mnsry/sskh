
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipment_instance_id')
                ->constrained('equipment_instances')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('maintenance_type')->default('preventive');
            $table->string('status')->default('pending');

            $table->text('description')->nullable();
            $table->text('problem_description')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('actions_taken')->nullable();
            $table->text('parts_replaced')->nullable();

            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('next_maintenance_at')->nullable();

            $table->decimal('labor_cost', 15, 2)->default(0);
            $table->decimal('parts_cost', 15, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->char('currency', 3)->default('IRR');

            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['equipment_instance_id', 'maintenance_type']);
            $table->index(['equipment_instance_id', 'status']);
            $table->index('scheduled_at');
            $table->index('next_maintenance_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
