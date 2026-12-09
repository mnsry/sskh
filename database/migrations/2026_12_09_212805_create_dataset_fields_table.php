
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataset_fields', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->cascadeOnDelete();

            $table->string('field_name');
            $table->string('label')->nullable();

            $table->string('data_type');
            $table->text('description')->nullable();

            $table->boolean('is_nullable')->default(true);
            $table->boolean('is_target')->default(false);
            $table->boolean('is_feature')->default(false);

            $table->json('config')->nullable();
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['dataset_id', 'field_name']);
            $table->index(['dataset_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_fields');
    }
};
