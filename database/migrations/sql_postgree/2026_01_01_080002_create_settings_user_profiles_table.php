<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('08_settings/db_sdnprojectmanagement_settings_account_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('settings_user_profiles');
    }
};
