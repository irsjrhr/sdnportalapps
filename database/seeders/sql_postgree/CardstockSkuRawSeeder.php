<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class CardstockSkuRawSeeder extends Seeder
{
    public function run(): void
    {
        PostgresScriptRunner::run(
            '04_db_cardstock/db_sdnportalapps_cardstock_sku_master_seed.sql',
            'db_cardstock'
        );

        PostgresScriptRunner::run(
            '04_db_cardstock/db_sdnportalapps_cardstock_sku_uoms_seed.sql',
            'db_cardstock'
        );

        PostgresScriptRunner::run(
            '04_db_cardstock/db_sdnportalapps_cardstock_sku_barcodes_seed.sql',
            'db_cardstock'
        );
    }
}
