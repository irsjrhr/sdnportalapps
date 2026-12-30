<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_monitoring';

    public function up(): void
    {
        PostgresScriptRunner::run(
            '03_db_monitoring/db_sdnportalapps_monitoring_backup_sp_ddl.sql',
            'db_monitoring'
        );
    }

    public function down(): void
    {
        // Kolom execution_mode & fungsi backup SP tidak di-drop otomatis.
    }
};
