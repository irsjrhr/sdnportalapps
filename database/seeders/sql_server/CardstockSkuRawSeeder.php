<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class CardstockSkuRawSeeder extends Seeder
{
    public function run(): void
    {
        SqlServerScriptRunner::run(
            '10_cardstock/db_sdnportalapps_cardstock_sku_master_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );

        SqlServerScriptRunner::run(
            '10_cardstock/db_sdnportalapps_cardstock_sku_uoms_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );

        SqlServerScriptRunner::run(
            '10_cardstock/db_sdnportalapps_cardstock_sku_barcodes_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );
    }
}
