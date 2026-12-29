<?php

namespace Database\Seeders\sql_postgree;

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Seeder;

class MasterHrRawSeeder extends Seeder
{
    public function run(): void
    {
        PostgresScriptRunner::run(
            '01_db_core/master_hr/db_sdnportalapps_mst_branches_seed.sql',
            'db_core'
        );

        PostgresScriptRunner::run(
            '01_db_core/master_hr/db_sdnportalapps_hr_departemen_seed.sql',
            'db_core'
        );

        PostgresScriptRunner::run(
            '01_db_core/master_hr/db_sdnportalapps_hr_jabatan_seed.sql',
            'db_core'
        );

        PostgresScriptRunner::run(
            '01_db_core/master_hr/db_sdnportalapps_hr_karyawan_seed.sql',
            'db_core'
        );
    }
}
