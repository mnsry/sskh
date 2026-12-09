
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversion_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('visitor_session_id')
                ->nullable()
                ->constrained('visitor_sessions')
                ->nullOnDelete();

            $table->foreignId('lead_id')
                ->nullable()
                ->constrained('leads')
                ->nullOnDelete();

            $table->foreignId('content_id')
                ->nullable()
                ->constrained('contents')
                ->nullOnDelete();

            $table->foreignId('campaign_id')
                ->nullable()
                ->constrained('campaigns')
                ->nullOnDelete();

            $table->string('conversion_type', 100);
            $table->string('conversion_source')->nullable();

            $table->decimal('conversion_value', 15, 2)->nullable();
            $table->string('currency', 10)->nullable();

            $table->json('conversion_data')->nullable();

            $table->timestamp('converted_at');

            $table->timestamps();

            $table->index(['conversion_type', 'converted_at']);
            $table->index(['visitor_session_id', 'converted_at']);
            $table->index('lead_id');
            $table->index('campaign_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversion_events');
    }
};
