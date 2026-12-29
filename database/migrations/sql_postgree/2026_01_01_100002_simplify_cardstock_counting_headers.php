<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_cardstock';

    public function up(): void
    {
        PostgresScriptRunner::run('04_db_cardstock/db_sdnportalapps_cardstock_simplify_headers_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Non-destructive rollback; gunakan DDL utama jika ingin mengembalikan kolom status/draft.
    }
};
