<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'db_core';

    public function up(): void
    {
        PostgresScriptRunner::run('01_db_core/settings/db_sdnportalapps_settings_account_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('settings_user_profiles');
    }
};
