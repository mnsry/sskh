
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_links', function (Blueprint $table) {
            $table->id();

            $table->foreignId('content_id')
                ->nullable()
                ->constrained('contents')
                ->cascadeOnDelete();

            $table->foreignId('campaign_id')
                ->nullable()
                ->constrained('campaigns')
                ->cascadeOnDelete();

            $table->foreignId('channel_id')
                ->nullable()
                ->constrained('channels')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('title');
            $table->string('code')->unique();
            $table->text('destination_url');

            $table->unsignedBigInteger('click_count')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['campaign_id', 'is_active']);
            $table->index(['content_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_links');
    }
};
