<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('10_cardstock/db_sdnportalapps_cardstock_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 10_cardstock/db_sdnportalapps_cardstock_ddl.sql
    }
};
