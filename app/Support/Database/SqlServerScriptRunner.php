<?php

namespace App\Support\Database;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class SqlServerScriptRunner
{
    /**
     * Execute a T-SQL script located under database/sql/sql_server/.
     */
    public static function run(string $relativePath, string $connection = 'sqlsrv_db_sdnportalapps'): void
    {
        $fullPath = database_path('sql/sql_server/' . ltrim($relativePath, '/\\'));

        if (! is_file($fullPath)) {
            throw new RuntimeException("SQL Server script not found: {$fullPath}");
        }

        $sql = file_get_contents($fullPath);

        if ($sql === false) {
            throw new RuntimeException("Unable to read SQL Server script: {$fullPath}");
        }

        // Remove UTF-8 BOM if present
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql) ?? $sql;

        // Split on standalone T-SQL GO batch separators
        $batches = preg_split('/^\s*GO\s*(?:--.*)?$/mi', $sql) ?: [];

        foreach ($batches as $batch) {
            $trimmed = trim($batch);

            if ($trimmed === '') {
                continue;
            }

            // Skip standalone USE [db_name]; statements so Laravel's active connection DB is respected
            $withoutUse = trim((string) preg_replace('/^\s*USE\s+\[[^\]]+\]\s*;?\s*$/mi', '', $trimmed));

            if ($withoutUse === '') {
                continue;
            }

            DB::connection($connection)->unprepared($withoutUse);
        }
    }
}
