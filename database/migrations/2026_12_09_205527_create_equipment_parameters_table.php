
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_parameters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipment_instance_id')
                ->constrained('equipment_instances')
                ->cascadeOnDelete();

            $table->string('parameter_name');
            $table->string('parameter_key')->nullable();

            $table->string('parameter_type')->default('other');
            $table->text('description')->nullable();

            $table->text('parameter_value')->nullable();
            $table->text('default_value')->nullable();

            $table->string('unit', 50)->nullable();
            $table->decimal('min_value', 20, 6)->nullable();
            $table->decimal('max_value', 20, 6)->nullable();

            $table->boolean('is_configurable')->default(true);
            $table->boolean('is_sensitive')->default(false);

            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['equipment_instance_id', 'parameter_type']);
            $table->index('parameter_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_parameters');
    }
};
