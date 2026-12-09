
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $checks = [
        'purchase_order_items' => [
            'purchase_order_items_quantity_positive_chk'
                => '`quantity` > 0',

            'purchase_order_items_unit_price_nonnegative_chk'
                => '`unit_price` >= 0',

            'purchase_order_items_discount_nonnegative_chk'
                => '`discount_amount` >= 0',

            'purchase_order_items_tax_nonnegative_chk'
                => '`tax_amount` >= 0',

            'purchase_order_items_total_nonnegative_chk'
                => '`total_amount` >= 0',
        ],

        'goods_receipt_items' => [
            'goods_receipt_items_received_positive_chk'
                => '`quantity_received` > 0',

            'goods_receipt_items_accepted_nonnegative_chk'
                => '`quantity_accepted` >= 0',

            'goods_receipt_items_rejected_nonnegative_chk'
                => '`quantity_rejected` >= 0',

            'goods_receipt_items_inspection_quantity_chk'
                => '`quantity_accepted` + `quantity_rejected` <= `quantity_received`',

            'goods_receipt_items_unit_cost_nonnegative_chk'
                => '`unit_cost` >= 0',
        ],

        'inventory_items' => [
            'inventory_items_quantity_nonnegative_chk'
                => '`quantity` >= 0',

            'inventory_items_reserved_nonnegative_chk'
                => '`reserved_quantity` >= 0',

            'inventory_items_reserved_limit_chk'
                => '`reserved_quantity` <= `quantity`',

            'inventory_items_minimum_nonnegative_chk'
                => '`minimum_quantity` >= 0',

            'inventory_items_maximum_limit_chk'
                => '`maximum_quantity` IS NULL OR `maximum_quantity` >= `minimum_quantity`',

            'inventory_items_average_cost_nonnegative_chk'
                => '`average_unit_cost` >= 0',
        ],

        'inventory_transactions' => [
            'inventory_transactions_quantity_positive_chk'
                => '`quantity` > 0',

            'inventory_transactions_unit_cost_nonnegative_chk'
                => '`unit_cost` >= 0',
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
                    throw new \RuntimeException(
                        "Invalid records found in {$table} for {$name}."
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
