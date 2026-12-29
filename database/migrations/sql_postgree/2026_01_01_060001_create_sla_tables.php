<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        PostgresScriptRunner::run('02_db_workspace/master_sla/db_sdnportalapps_sla_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 06_master_sla/db_sdnportalapps_sla_ddl.sql
    }
};