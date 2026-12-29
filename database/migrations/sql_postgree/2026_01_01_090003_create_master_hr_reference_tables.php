<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    protected $connection = 'db_core';

    public function up(): void
    {
        PostgresScriptRunner::run(
            '01_db_core/master_hr/db_sdnportalapps_master_hr_reference_ddl.sql',
            'db_core'
        );
    }

    public function down(): void
    {
        // Referensi master HR tidak di-drop otomatis demi keamanan data karyawan.
    }
};
