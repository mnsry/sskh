
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment_instances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                ->constrained('projects')
                ->restrictOnDelete();

            $table->foreignId('equipment_type_id')
                ->nullable()
                ->constrained('equipment_types')
                ->restrictOnDelete();

            $table->foreignId('product_id')
                ->nullable()
                ->constrained('products')
                ->restrictOnDelete();

            $table->foreignId('product_brand_id')
                ->nullable()
                ->constrained('product_brands')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('asset_code')->nullable();

            $table->string('location')->nullable();
            $table->string('installation_position')->nullable();

            $table->text('technical_description')->nullable();
            $table->json('technical_specs')->nullable();

            $table->date('installed_at')->nullable();
            $table->date('commissioned_at')->nullable();

            $table->string('status')->default('installed');
            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['project_id', 'status']);
            $table->index('serial_number');
            $table->index('asset_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_instances');
    }
};
