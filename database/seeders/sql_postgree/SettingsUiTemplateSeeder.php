<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SettingsUiTemplateSeeder extends Seeder
{
    protected string $connection = 'pqsql-dbsdnprojectmanagement';

    public function run(): void
    {
        PostgresScriptRunner::run('08_settings/db_sdnprojectmanagement_settings_seed.sql', $this->connection);
    }
}
