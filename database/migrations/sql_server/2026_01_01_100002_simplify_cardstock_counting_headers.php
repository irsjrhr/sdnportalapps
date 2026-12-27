<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('10_cardstock/db_sdnportalapps_cardstock_simplify_headers_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Non-destructive rollback; gunakan DDL utama jika ingin mengembalikan kolom status/draft.
    }
};
