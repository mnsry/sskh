
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('name');
            $table->string('slug')->nullable();

            $table->text('description')->nullable();

            $table->json('layout')->nullable();
            $table->json('settings')->nullable();

            $table->boolean('is_default')->default(false);
            $table->string('visibility')->default('private');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_default']);
            $table->index('visibility');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboards');
    }
};
