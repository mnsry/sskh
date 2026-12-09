
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_photos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->string('title')->nullable();
            $table->string('photo_type')->default('other');
            $table->text('description')->nullable();

            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->string('thumbnail_path')->nullable();
            $table->dateTime('taken_at')->nullable();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'photo_type']);
            $table->index(['project_id', 'is_active']);
            $table->index('taken_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_photos');
    }
};
