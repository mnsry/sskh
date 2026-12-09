<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $checks = [
        'predictions' => [
            'predictions_confidence_range_chk' => '
                `confidence` IS NULL
                OR (`confidence` >= 0 AND `confidence` <= 1)
            ',
        ],

        'recommendations' => [
            'recommendations_confidence_range_chk' => '
                `confidence` IS NULL
                OR (`confidence` >= 0 AND `confidence` <= 1)
            ',
        ],

        'analysis_runs' => [
            'analysis_runs_date_range_chk' => '
                `started_at` IS NULL
                OR `completed_at` IS NULL
                OR `completed_at` >= `started_at`
            ',
        ],

        'model_versions' => [
            'model_versions_date_range_chk' => '
                `trained_at` IS NULL
                OR `deployed_at` IS NULL
                OR `deployed_at` >= `trained_at`
            ',
        ],

        'decision_logs' => [
            'decision_logs_evaluation_date_chk' => '
                `decided_at` IS NULL
                OR `evaluated_at` IS NULL
                OR `evaluated_at` >= `decided_at`
            ',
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