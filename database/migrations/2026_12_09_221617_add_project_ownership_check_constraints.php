
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $constraints = [
        'project_requests' => [
            'name' => 'project_requests_customer_or_lead_chk',
            'first' => 'customer_id',
            'second' => 'lead_id',
        ],

        'project_locations' => [
            'name' => 'project_locations_request_or_project_chk',
            'first' => 'project_request_id',
            'second' => 'project_id',
        ],

        'project_requirements' => [
            'name' => 'project_requirements_request_or_project_chk',
            'first' => 'project_request_id',
            'second' => 'project_id',
        ],
    ];

    public function up(): void
    {
        foreach ($this->constraints as $table => $config) {
            $first = $config['first'];
            $second = $config['second'];
            $constraint = $config['name'];

            $hasInvalidRecords = DB::table($table)
                ->where(function ($query) use ($first, $second) {
                    $query->where(function ($q) use ($first, $second) {
                        $q->whereNull($first)
                            ->whereNull($second);
                    })->orWhere(function ($q) use ($first, $second) {
                        $q->whereNotNull($first)
                            ->whereNotNull($second);
                    });
                })
                ->exists();

            if ($hasInvalidRecords) {
                throw new RuntimeException(
                    "Cannot add ownership constraint: invalid records exist in {$table}."
                );
            }

            $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('CONSTRAINT_NAME', $constraint)
                ->where('CONSTRAINT_TYPE', 'CHECK')
                ->exists();

            if (!$exists) {
                DB::statement(
                    "ALTER TABLE `{$table}`
                    ADD CONSTRAINT `{$constraint}`
                    CHECK (
                        (`{$first}` IS NOT NULL AND `{$second}` IS NULL)
                        OR
                        (`{$first}` IS NULL AND `{$second}` IS NOT NULL)
                    )"
                );
            }
        }
    }

    public function down(): void
    {
        foreach ($this->constraints as $table => $config) {
            $constraint = $config['name'];

            $exists = DB::table('information_schema.TABLE_CONSTRAINTS')
                ->where('CONSTRAINT_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', $table)
                ->where('CONSTRAINT_NAME', $constraint)
                ->where('CONSTRAINT_TYPE', 'CHECK')
                ->exists();

            if ($exists) {
                DB::statement(
                    "ALTER TABLE `{$table}`
                    DROP CHECK `{$constraint}`"
                );
            }
        }
    }
};
