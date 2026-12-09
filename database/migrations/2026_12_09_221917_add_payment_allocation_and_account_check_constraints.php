
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $checks = [
        'payments' => [
            'payments_amount_positive_chk' => '`amount` > 0',
        ],

        'payment_allocations' => [
            'payment_allocations_amount_positive_chk' =>
                '`allocated_amount` > 0',

            'payment_allocations_invoice_or_contract_chk' =>
                '(
                    (`invoice_id` IS NOT NULL AND `contract_id` IS NULL)
                    OR
                    (`invoice_id` IS NULL AND `contract_id` IS NOT NULL)
                )',
        ],

        'account_transactions' => [
            'account_transactions_payment_or_expense_chk' =>
                'NOT (`payment_id` IS NOT NULL AND `expense_id` IS NOT NULL)',

            'account_transactions_amount_positive_chk' =>
                '`amount` > 0',
        ],
    ];

    public function up(): void
    {
        foreach ($this->checks as $table => $constraints) {
            foreach ($constraints as $name => $expression) {
                $invalid = DB::table($table)
                    ->whereRaw("NOT ({$expression})")
                    ->exists();

                if ($invalid) {
                    throw new RuntimeException(
                        "Invalid financial records found in {$table} for {$name}."
                    );
                }

                $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                    ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                    ->where('TABLE_NAME', $table)
                    ->where('CONSTRAINT_NAME', $name)
                    ->where('CONSTRAINT_TYPE', 'CHECK')
                    ->exists();

                if (!$exists) {
                    DB::statement(
                        "ALTER TABLE `{$table}`
                        ADD CONSTRAINT `{$name}`
                        CHECK ({$expression})"
                    );
                }
            }
        }
    }

    public function down(): void
    {
        foreach ($this->checks as $table => $constraints) {
            foreach ($constraints as $name => $expression) {
                $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                    ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                    ->where('TABLE_NAME', $table)
                    ->where('CONSTRAINT_NAME', $name)
                    ->where('CONSTRAINT_TYPE', 'CHECK')
                    ->exists();

                if ($exists) {
                    DB::statement(
                        "ALTER TABLE `{$table}` DROP CHECK `{$name}`"
                    );
                }
            }
        }
    }
};
