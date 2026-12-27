<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_rename_barcode_warehouse_to_cardstock.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server script: 01_core_rbac_logging/db_sdnportalapps_rename_barcode_warehouse_to_cardstock.sql
    }
};
