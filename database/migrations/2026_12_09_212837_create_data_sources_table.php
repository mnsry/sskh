
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_sources', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('source_type');
            $table->text('description')->nullable();

            $table->string('connection_driver')->nullable();
            $table->json('connection_config')->nullable();

            $table->string('credentials_reference')->nullable();

            $table->string('status')->default('active');

            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['source_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_sources');
    }
};
