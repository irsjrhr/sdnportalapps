<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SettingsUiTemplateSeeder extends Seeder
{
    protected string $connection = 'pqsql_db_sdnportalapps';

    public function run(): void
    {
        PostgresScriptRunner::run('08_settings/db_sdnportalapps_settings_seed.sql', $this->connection);
    }
}
