<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_monitoring';

    public function up(): void
    {
        SqlServerScriptRunner::run(
            '07_monitoring/db_sdnportalapps_monitoring_server_syntax_ddl.sql',
            'db_monitoring'
        );
    }

    public function down(): void
    {
        // Kolom sp_exec_syntax tidak di-drop otomatis.
    }
};
