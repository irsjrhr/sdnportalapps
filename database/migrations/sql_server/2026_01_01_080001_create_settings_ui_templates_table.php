<?php

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        SqlServerScriptRunner::run('08_settings/db_sdnportalapps_settings_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('settings_ui_templates');
    }
};
