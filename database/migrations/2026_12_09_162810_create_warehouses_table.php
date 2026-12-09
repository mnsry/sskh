<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('warehouses')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('code')->unique();

            $table->string('warehouse_type')->default('main');

            $table->text('address')->nullable();
            $table->text('description')->nullable();

            $table->foreignId('manager_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['parent_id', 'is_active']);
            $table->index('warehouse_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};