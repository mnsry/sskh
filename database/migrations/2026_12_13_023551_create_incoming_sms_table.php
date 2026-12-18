<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('incoming_sms', function (Blueprint $table) {
            $table->id();
            $table->string('gateway_event_id')->unique();
            $table->string('device_id', 64)->nullable();
            $table->string('sender', 512)->nullable();
            $table->string('recipient', 512)->nullable();
            $table->unsignedTinyInteger('sim_number')->nullable();
            $table->text('content');
            $table->timestamp('received_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('incoming_sms');
    }
};
