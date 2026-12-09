
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('algorithms', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('algorithm_type');
            $table->string('family')->nullable();

            $table->string('framework')->nullable();
            $table->string('framework_version')->nullable();

            $table->text('description')->nullable();

            $table->json('config_schema')->nullable();
            $table->json('default_config')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['algorithm_type', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('algorithms');
    }
};
