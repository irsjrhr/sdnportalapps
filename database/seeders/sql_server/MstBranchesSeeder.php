<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class MstBranchesSeeder extends Seeder
{
    public function run(): void
    {
        SqlServerScriptRunner::run(
            '09_master_hr/db_sdnportalapps_mst_branches_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );
    }
}
