
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $checks = [
            'invoice_items' => [
                'invoice_items_quantity_positive_chk' =>
                    '`quantity` > 0',

                'invoice_items_unit_price_nonnegative_chk' =>
                    '`unit_price` >= 0',

                'invoice_items_discount_nonnegative_chk' =>
                    '`discount_amount` >= 0',

                'invoice_items_tax_rate_nonnegative_chk' =>
                    '`tax_rate` >= 0',

                'invoice_items_tax_amount_nonnegative_chk' =>
                    '`tax_amount` >= 0',

                'invoice_items_total_nonnegative_chk' =>
                    '`total_amount` >= 0',
            ],
        ];

        foreach ($checks as $table => $constraints) {
            foreach ($constraints as $name => $expression) {
                $invalid = DB::table($table)
                    ->whereRaw("NOT ({$expression})")
                    ->exists();

                if ($invalid) {
                    throw new RuntimeException(
                        "Invalid financial data found in {$table} for {$name}."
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
        $constraints = [
            'invoice_items' => [
                'invoice_items_quantity_positive_chk',
                'invoice_items_unit_price_nonnegative_chk',
                'invoice_items_discount_nonnegative_chk',
                'invoice_items_tax_rate_nonnegative_chk',
                'invoice_items_tax_amount_nonnegative_chk',
                'invoice_items_total_nonnegative_chk',
            ],
        ];

        foreach ($constraints as $table => $names) {
            foreach ($names as $name) {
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
