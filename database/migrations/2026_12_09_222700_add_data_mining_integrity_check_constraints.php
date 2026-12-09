<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $checks = [
        'predictions' => [
            'predictions_confidence_range_chk' =>
                '`confidence` IS NULL OR (`confidence` >= 0 AND `confidence` <= 1)',

            'predictions_target_pair_chk' =>
                '(`target_type` IS NULL AND `target_id` IS NULL)
                 OR (`target_type` IS NOT NULL AND `target_id` IS NOT NULL)',
        ],

        'recommendations' => [
            'recommendations_confidence_range_chk' =>
                '`confidence` IS NULL OR (`confidence` >= 0 AND `confidence` <= 1)',

            'recommendations_target_pair_chk' =>
                '(`target_type` IS NULL AND `target_id` IS NULL)
                 OR (`target_type` IS NOT NULL AND `target_id` IS NOT NULL)',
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