<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class CardstockSeeder extends Seeder
{
    protected string $connection = 'db_cardstock';

    public function run(): void
    {
        SqlServerScriptRunner::run('10_cardstock/db_sdnportalapps_cardstock_seed.sql', $this->connection);
    }
}
