
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_widgets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dashboard_id')
                ->constrained('dashboards')
                ->cascadeOnDelete();

            $table->string('widget_type');
            $table->string('title');

            $table->json('query_config')->nullable();
            $table->json('settings')->nullable();
            $table->json('position')->nullable();

            $table->unsignedInteger('refresh_interval')->nullable();
            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['dashboard_id', 'sort_order']);
            $table->index(['dashboard_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_widgets');
    }
};
