<?php

use App\Support\Database\PostgresScriptRunner;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'pqsql-dbsdnprojectmanagement';

    public function up(): void
    {
        PostgresScriptRunner::run('09_master_hr/db_sdnprojectmanagement_master_hr_ddl.sql', $this->connection);
    }

    public function down(): void
    {
        $schema = Schema::connection($this->connection);
        $schema->dropIfExists('karyawan_cabang');
        $schema->dropIfExists('users_karyawan');
        $schema->dropIfExists('karyawan');
        $schema->dropIfExists('jabatan');
        $schema->dropIfExists('departemen');
        $schema->dropIfExists('cabang');
    }
};
