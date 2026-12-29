<?php

namespace Database\Seeders\sql_server;

use App\Support\Database\SqlServerScriptRunner;
use Illuminate\Database\Seeder;

class MasterHrRawSeeder extends Seeder
{
    public function run(): void
    {
        SqlServerScriptRunner::run(
            '09_master_hr/db_sdnportalapps_mst_branches_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );

        SqlServerScriptRunner::run(
            '09_master_hr/db_sdnportalapps_hr_departemen_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );

        SqlServerScriptRunner::run(
            '09_master_hr/db_sdnportalapps_hr_jabatan_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );

        SqlServerScriptRunner::run(
            '09_master_hr/db_sdnportalapps_hr_karyawan_seed.sql',
            'sqlsrv_db_sdnportalapps'
        );
    }
}
