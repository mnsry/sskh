
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scada_projects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('platform')->nullable();
            $table->string('software_name')->nullable();
            $table->string('software_version')->nullable();

            $table->string('architecture')->nullable();
            $table->json('communication_protocols')->nullable();

            $table->text('description')->nullable();

            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('file_extension', 20)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->string('version', 50)->nullable();
            $table->boolean('is_latest')->default(true);

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('developed_at')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'platform']);
            $table->index(['project_id', 'is_latest']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scada_projects');
    }
};
