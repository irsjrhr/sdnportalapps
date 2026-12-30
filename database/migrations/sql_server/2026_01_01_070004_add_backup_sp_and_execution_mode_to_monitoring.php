<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_monitoring';

    public function up(): void
    {
        SqlServerScriptRunner::run(
            '07_monitoring/db_sdnportalapps_monitoring_backup_sp_ddl.sql',
            'db_monitoring'
        );
    }

    public function down(): void
    {
        // Kolom execution_mode & SP backup tidak di-drop otomatis.
    }
};
