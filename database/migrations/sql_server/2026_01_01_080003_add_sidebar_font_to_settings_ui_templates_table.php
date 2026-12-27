<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'sqlsrv_db_sdnportalapps';

    public function up(): void
    {
        if (Schema::connection($this->connection)->hasTable('settings_ui_templates')) {
            Schema::connection($this->connection)->table('settings_ui_templates', function (Blueprint $table) {
                if (! Schema::connection($this->connection)->hasColumn('settings_ui_templates', 'secondary_sidebar_font')) {
                    $table->string('secondary_sidebar_font', 80)->default('Plus Jakarta Sans')->after('secondary_sidebar_bg');
                }
                if (! Schema::connection($this->connection)->hasColumn('settings_ui_templates', 'secondary_sidebar_font_color')) {
                    $table->string('secondary_sidebar_font_color', 20)->default('auto')->after('secondary_sidebar_font');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection($this->connection)->hasTable('settings_ui_templates')) {
            Schema::connection($this->connection)->table('settings_ui_templates', function (Blueprint $table) {
                if (Schema::connection($this->connection)->hasColumn('settings_ui_templates', 'secondary_sidebar_font_color')) {
                    $table->dropColumn('secondary_sidebar_font_color');
                }
                if (Schema::connection($this->connection)->hasColumn('settings_ui_templates', 'secondary_sidebar_font')) {
                    $table->dropColumn('secondary_sidebar_font');
                }
            });
        }
    }
};
