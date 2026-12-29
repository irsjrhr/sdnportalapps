<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class CardstockSeeder extends Seeder
{
    protected string $connection = 'db_cardstock';

    public function run(): void
    {
        PostgresScriptRunner::run('04_db_cardstock/db_sdnportalapps_cardstock_seed.sql', $this->connection);
    }
}
