
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->nullable()
                ->constrained('projects')
                ->restrictOnDelete();

            $table->foreignId('equipment_instance_id')
                ->nullable()
                ->constrained('equipment_instances')
                ->restrictOnDelete();

            $table->string('warranty_code')->nullable()->unique();
            $table->string('title');
            $table->string('provider')->nullable();

            $table->text('description')->nullable();
            $table->text('terms')->nullable();
            $table->text('exclusions')->nullable();

            $table->date('start_date');
            $table->date('end_date');

            $table->string('status')->default('active');

            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();

            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index(['equipment_instance_id', 'status']);
            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warranties');
    }
};
