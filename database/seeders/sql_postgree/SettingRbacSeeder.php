<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class SettingRbacSeeder extends Seeder
{
    protected string $connection = 'db_core';

    public function run(): void
    {
        PostgresScriptRunner::run('01_db_core/rbac/db_sdnportalapps_setting_rbac_seed.sql', $this->connection);
    }
}
