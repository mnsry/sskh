<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')
                ->nullable()
                ->constrained('customers')
                ->restrictOnDelete();

            $table->foreignId('lead_id')
                ->nullable()
                ->constrained('leads')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('type');
            $table->string('subject');
            $table->text('description')->nullable();

            $table->timestamp('interaction_at');
            $table->unsignedInteger('duration')->nullable();

            $table->text('result')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['customer_id', 'interaction_at']);
            $table->index(['lead_id', 'interaction_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interactions');
    }
};