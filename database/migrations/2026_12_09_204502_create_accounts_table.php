
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();

            $table->string('title');

            $table->string('account_code')->unique();

            $table->string('account_type')->default('bank');

            $table->string('bank_name')->nullable();

            $table->string('account_number')->nullable();

            $table->string('card_number')->nullable();

            $table->string('sheba_number')->nullable();

            $table->char('currency', 3)->default('IRR');

            $table->decimal('initial_balance', 15, 2)->default(0);

            $table->decimal('current_balance', 15, 2)->default(0);

            $table->boolean('is_active')->default(true);

            $table->text('description')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['account_type', 'is_active']);
            $table->index('bank_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
