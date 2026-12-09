
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dataset_data_sources', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->cascadeOnDelete();

            $table->foreignId('data_source_id')
                ->constrained('data_sources')
                ->cascadeOnDelete();

            $table->string('sync_mode')->default('manual');
            $table->json('mapping_config')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();

            $table->timestamps();

            $table->unique(
                ['dataset_id', 'data_source_id'],
                'dataset_data_sources_unique'
            );

            $table->index(['data_source_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dataset_data_sources');
    }
};
