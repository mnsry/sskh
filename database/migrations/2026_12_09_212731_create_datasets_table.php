
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('datasets', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->string('dataset_type')->nullable();
            $table->string('status')->default('active');

            $table->json('config')->nullable();
            $table->timestamp('last_collected_at')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['dataset_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('datasets');
    }
};
