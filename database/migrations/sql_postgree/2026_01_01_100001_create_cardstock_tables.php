<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql_db_sdnportalapps';

    public function up(): void
    {
        PostgresScriptRunner::run('10_cardstock/db_sdnportalapps_cardstock_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 10_cardstock/db_sdnportalapps_cardstock_ddl.sql
    }
};
