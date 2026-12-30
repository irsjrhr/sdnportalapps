<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_workspace';

    public function up(): void
    {
        SqlServerScriptRunner::run(
            '02_workspace_projects/db_sdnportalapps_workspace_project_governance_ddl.sql',
            'db_workspace'
        );
    }

    public function down(): void
    {
        // Kolom governance (affected_team, pic_user, workaround, action_plan, historical_data) tidak di-drop otomatis.
    }
};
