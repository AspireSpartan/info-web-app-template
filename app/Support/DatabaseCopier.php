<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class DatabaseCopier
{
    /** Copies every row and keeps its id. Returns how many rows were copied. */
    public function copy(string $from, string $to): int
    {
        foreach (DataTables::ALL as $table) {
            if (! Schema::connection($from)->hasTable($table)) {
                throw new RuntimeException("The database in use now has no \"$table\" table. Run \"php artisan migrate\" first.");
            }

            if (DB::connection($to)->table($table)->exists()) {
                throw new RuntimeException("The new database already has rows in \"$table\". Nothing was copied, so nothing could be mixed up.");
            }
        }

        // All or nothing: a failure half way leaves the new database empty.
        return DB::connection($to)->transaction(function () use ($from, $to) {
            $rows = 0;

            foreach (DataTables::ALL as $table) {
                DB::connection($from)->table($table)->orderBy('id')->chunk(200, function ($chunk) use ($to, $table, &$rows) {
                    DB::connection($to)->table($table)->insert($chunk->map(fn ($row) => (array) $row)->all());
                    $rows += $chunk->count();
                });

                $this->continueNumbering($to, $table);
            }

            return $rows;
        });
    }

    /** PostgreSQL does not notice ids that were given, so it would hand them out again. */
    private function continueNumbering(string $connection, string $table): void
    {
        if (DB::connection($connection)->getDriverName() === 'pgsql') {
            DB::connection($connection)->select(
                "select setval(pg_get_serial_sequence('$table', 'id'), (select coalesce(max(id), 0) + 1 from $table), false)"
            );
        }
    }
}
