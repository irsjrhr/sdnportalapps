<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class SettingsUiTemplateSeeder extends Seeder
{
    protected string $connection = 'db_core';

    public function run(): void
    {
        SqlServerScriptRunner::run('08_settings/db_sdnportalapps_settings_seed.sql', $this->connection);
    }
}
