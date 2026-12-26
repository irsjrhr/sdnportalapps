<?php

namespace App\Support\Database;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class PostgresScriptRunner
{
    /**
     * Execute a PostgreSQL script located under database/sql/sql_postgree/.
     */
    public static function run(string $relativePath, string $connection = 'pqsql-dbsdnprojectmanagement'): void
    {
        $fullPath = database_path('sql/sql_postgree/' . ltrim($relativePath, '/\\'));

        if (! is_file($fullPath)) {
            throw new RuntimeException("PostgreSQL script not found: {$fullPath}");
        }

        $sql = file_get_contents($fullPath);

        if ($sql === false) {
            throw new RuntimeException("Unable to read PostgreSQL script: {$fullPath}");
        }

        // Remove UTF-8 BOM if present
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql) ?? $sql;

        if (trim($sql) === '') {
            return;
        }

        DB::connection($connection)->unprepared($sql);
    }
}
