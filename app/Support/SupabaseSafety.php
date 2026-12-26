<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Supabase also offers every table to the internet through its own web API.
 * Turning on row level security, without any policies, closes that door. The
 * site is not affected, because it signs in as the owner of the tables.
 */
class SupabaseSafety
{
    public function handle(): void
    {
        if (DB::connection()->getName() !== 'supabase') {
            return;
        }

        foreach (Schema::getTableListing('public', schemaQualified: false) as $table) {
            DB::statement(sprintf('alter table %s enable row level security', DB::getQueryGrammar()->wrapTable($table)));
        }
    }
}
