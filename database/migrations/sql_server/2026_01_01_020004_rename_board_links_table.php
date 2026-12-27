<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('02_workspace_projects/db_sdnportalapps_rename_board_links_table.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only SQL Server DDL script: 02_workspace_projects/db_sdnportalapps_rename_board_links_table.sql
    }
};