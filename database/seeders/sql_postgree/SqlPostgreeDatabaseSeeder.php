<?php

namespace Database\Seeders\sql_postgree;

use Illuminate\Database\Seeder;

class SqlPostgreeDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RbacSqlSeeder::class,
            PermissionModuleSeeder::class,
            MasterModulesPermissionsSeeder::class,
            MasterProjectRbacSeeder::class,
            WorkspaceModulesPermissionsSeeder::class,
            CardstockRbacSeeder::class,
            SettingRbacSeeder::class,
            MasterHrRbacSeeder::class,
            SyncPermissionModulesSeeder::class,
            ConcatAppSlugPermissionsSeeder::class,
            WorkspaceSeeder::class,
            KanbanProjectSeeder::class,
            OmniInvoiceAiProjectSeeder::class,
            ReconSndZhProjectSeeder::class,
            HrisProjectSeeder::class,
            ProjectAuthSeeder::class,
            DocumentsSeeder::class,
            BlueprintEnterpriseTemplateSeeder::class,
            BrdEnterpriseTemplateSeeder::class,
            BrdReconTemplateSeeder::class,
            FsdEnterpriseTemplateSeeder::class,
            PrdMiddlewareTemplateSeeder::class,
            ReconSuiteTemplatesSeeder::class,
            SlaSeeder::class,
            MonitoringSeeder::class,
            SdnMiddlewareTrafficEndpointsSeeder::class,
            HrisTrafficEndpointsSeeder::class,
            SettingsUiTemplateSeeder::class,
            MasterHrSeeder::class,
            CardstockSeeder::class,
        ]);
    }
}