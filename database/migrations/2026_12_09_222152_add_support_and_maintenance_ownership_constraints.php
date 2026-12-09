
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $checks = [
        'service_visits' => [
            'service_visits_cost_nonnegative_chk' =>
                '`cost` IS NULL OR `cost` >= 0',
        ],

        'maintenance_plans' => [
            'maintenance_plans_estimated_cost_nonnegative_chk' =>
                '`estimated_cost` IS NULL OR `estimated_cost` >= 0',

            'maintenance_plans_date_range_chk' =>
                '`end_date` IS NULL OR `start_date` IS NULL OR `end_date` >= `start_date`',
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
