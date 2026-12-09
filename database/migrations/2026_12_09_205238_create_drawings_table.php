
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drawings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('drawing_type')->default('other');
            $table->string('drawing_number')->nullable();
            $table->text('description')->nullable();

            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->string('format', 30)->nullable();
            $table->string('version', 50)->nullable();
            $table->boolean('is_latest')->default(true);

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'drawing_type']);
            $table->index(['project_id', 'is_latest']);
            $table->index('drawing_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drawings');
    }
};
