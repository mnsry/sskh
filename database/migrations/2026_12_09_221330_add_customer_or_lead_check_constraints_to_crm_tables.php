
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'interactions' => 'interactions_customer_or_lead_chk',
            'notes' => 'notes_customer_or_lead_chk',
            'follow_ups' => 'follow_ups_customer_or_lead_chk',
        ];

        foreach ($tables as $table => $constraint) {
            $hasInvalidRecords = DB::table($table)
                ->where(function ($query) {
                    $query->where(function ($q) {
                        $q->whereNull('customer_id')
                            ->whereNull('lead_id');
                    })->orWhere(function ($q) {
                        $q->whereNotNull('customer_id')
                            ->whereNotNull('lead_id');
                    });
                })
                ->exists();

            if ($hasInvalidRecords) {
                throw new RuntimeException(
                    "Cannot add CRM constraint: invalid records exist in {$table}."
                );
            }

            DB::statement(
                "ALTER TABLE `{$table}`
                ADD CONSTRAINT `{$constraint}`
                CHECK (
                    (customer_id IS NOT NULL AND lead_id IS NULL)
                    OR
                    (customer_id IS NULL AND lead_id IS NOT NULL)
                )"
            );
        }
    }

    public function down(): void
    {
        $constraints = [
            'interactions' => 'interactions_customer_or_lead_chk',
            'notes' => 'notes_customer_or_lead_chk',
            'follow_ups' => 'follow_ups_customer_or_lead_chk',
        ];

        foreach ($constraints as $table => $constraint) {
            DB::statement(
                "ALTER TABLE `{$table}`
                DROP CHECK `{$constraint}`"
            );
        }
    }
};
