<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('02_workspace_projects/db_sdnprojectmanagement_rename_board_links_table.sql', $this->connection);
    }

    public function down(): void
    {
        // Forward-only PostgreSQL DDL script: 02_workspace_projects/db_sdnprojectmanagement_rename_board_links_table.sql
    }
};