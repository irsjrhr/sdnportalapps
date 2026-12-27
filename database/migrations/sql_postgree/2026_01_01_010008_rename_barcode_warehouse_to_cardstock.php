<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql_db_sdnportalapps';

    public function up(): void
    {
        PostgresScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_rename_barcode_warehouse_to_cardstock.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL script: 01_core_rbac_logging/db_sdnportalapps_rename_barcode_warehouse_to_cardstock.sql
    }
};
