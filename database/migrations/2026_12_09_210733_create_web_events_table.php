
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('web_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('visitor_session_id')
                ->constrained('visitor_sessions')
                ->cascadeOnDelete();

            $table->foreignId('content_id')
                ->nullable()
                ->constrained('contents')
                ->nullOnDelete();

            $table->foreignId('channel_id')
                ->nullable()
                ->constrained('channels')
                ->nullOnDelete();

            $table->string('event_type', 100);
            $table->string('event_name')->nullable();

            $table->text('page_url')->nullable();
            $table->text('referrer_url')->nullable();

            $table->json('event_data')->nullable();

            $table->timestamp('occurred_at');

            $table->timestamps();

            $table->index(['visitor_session_id', 'occurred_at']);
            $table->index(['event_type', 'occurred_at']);
            $table->index(['content_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('web_events');
    }
};
