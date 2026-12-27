<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class BarcodeWarehouseRbacSeeder extends Seeder
{
    protected string $connection = 'sqlsrv_db_sdnportalapps';

    public function run(): void
    {
        SqlServerScriptRunner::run('01_core_rbac_logging/db_sdnportalapps_barcode_warehouse_rbac_seed.sql', $this->connection);
    }
}
