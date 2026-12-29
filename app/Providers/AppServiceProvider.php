<?php

namespace App\Providers;

use App\Models\Cardstock\CardstockCountingAuditTrail;
use App\Models\Cardstock\CardstockCountingDetail;
use App\Models\Cardstock\CardstockCountingHeader;
use App\Models\Cardstock\CardstockIdempotencyKey;
use App\Models\Cardstock\CardstockKategoriKegiatan;
use App\Models\Cardstock\CardstockKategoriKegiatanRule;
use App\Models\Cardstock\CardstockOpeningBalance;
use App\Models\Cardstock\CardstockSkuBarcode;
use App\Models\Cardstock\CardstockSkuMaster;
use App\Models\Cardstock\CardstockSkuUom;
use App\Models\Rbac\App;
use App\Models\Hr\BranchRegion;
use App\Models\Hr\Cabang;
use App\Models\Hr\Departemen;
use App\Models\Hr\Jabatan;
use App\Models\Hr\Karyawan;
use App\Models\Hr\KaryawanCabang;
use App\Models\Hr\StatusKaryawan;
use App\Models\Hr\StatusKawin;
use App\Models\Hr\UserKaryawan;
use App\Models\Setting\SettingsUiTemplate;
use App\Models\Setting\SettingsUserProfile;
use App\Models\Rbac\Module;
use App\Models\Monitoring\MonitoringDatabase;
use App\Models\Monitoring\MonitoringDatabaseServer;
use App\Models\Monitoring\MonitoringDatabaseSource;
use App\Models\Monitoring\MonitoringDatabaseSpTemplate;
use App\Models\Monitoring\MonitoringDatabaseType;
use App\Models\Monitoring\MonitoringDomain;
use App\Models\Monitoring\MonitoringServer;
use App\Models\Monitoring\MonitoringTrafficEndpoint;
use App\Models\Rbac\Permission;
use App\Models\Rbac\Role;
use App\Models\Rbac\User;
use App\Models\Workspace\WorkspaceBoard;
use App\Models\Workspace\WorkspaceBoardLink;
use App\Models\Workspace\WorkspaceCmsTemplate;
use App\Models\Workspace\WorkspaceDocument;
use App\Models\Workspace\WorkspaceDocumentComment;
use App\Models\Workspace\WorkspaceDocumentTemplate;
use App\Models\Workspace\WorkspaceDocumentType;
use App\Models\Workspace\WorkspaceDocumentTypeHasTemplate;
use App\Models\Workspace\WorkspaceDocumentVersion;
use App\Models\Workspace\WorkspaceMessage;
use App\Models\Workspace\WorkspaceProject;
use App\Models\Workspace\WorkspaceProjectGithubConfig;
use App\Models\Workspace\WorkspaceProjectModelHasRole;
use App\Models\Workspace\WorkspaceProjectModule;
use App\Models\Workspace\WorkspaceProjectPermission;
use App\Models\Workspace\WorkspaceProjectRole;
use App\Models\Workspace\WorkspaceSetting;
use App\Models\Workspace\WorkspaceSlaPolicy;
use App\Models\Workspace\WorkspaceSlaTier;
use App\Models\Workspace\WorkspaceTask;
use App\Observers\Rbac\AppObserver;
use App\Observers\Hr\BranchRegionObserver;
use App\Observers\Hr\CabangObserver;
use App\Observers\Hr\DepartemenObserver;
use App\Observers\Hr\JabatanObserver;
use App\Observers\Hr\KaryawanObserver;
use App\Observers\Hr\KaryawanCabangObserver;
use App\Observers\Hr\StatusKaryawanObserver;
use App\Observers\Hr\StatusKawinObserver;
use App\Observers\Hr\UserKaryawanObserver;
use App\Observers\Setting\SettingsUiTemplateObserver;
use App\Observers\Setting\SettingsUserProfileObserver;
use App\Observers\Rbac\ModuleObserver;
use App\Observers\Monitoring\MonitoringDatabaseObserver;
use App\Observers\Monitoring\MonitoringDatabaseServerObserver;
use App\Observers\Monitoring\MonitoringDatabaseSourceObserver;
use App\Observers\Monitoring\MonitoringDatabaseSpTemplateObserver;
use App\Observers\Monitoring\MonitoringDatabaseTypeObserver;
use App\Observers\Monitoring\MonitoringDomainObserver;
use App\Observers\Monitoring\MonitoringServerObserver;
use App\Observers\Monitoring\MonitoringTrafficEndpointObserver;
use App\Observers\Rbac\PermissionObserver;
use App\Observers\Rbac\RoleObserver;
use App\Observers\Rbac\UserObserver;
use App\Observers\Workspace\WorkspaceBoardLinkObserver;
use App\Observers\Workspace\WorkspaceBoardObserver;
use App\Observers\Workspace\WorkspaceCmsTemplateObserver;
use App\Observers\Cardstock\CardstockCountingAuditTrailObserver;
use App\Observers\Cardstock\CardstockCountingDetailObserver;
use App\Observers\Cardstock\CardstockCountingHeaderObserver;
use App\Observers\Cardstock\CardstockIdempotencyKeyObserver;
use App\Observers\Cardstock\CardstockKategoriKegiatanObserver;
use App\Observers\Cardstock\CardstockKategoriKegiatanRuleObserver;
use App\Observers\Cardstock\CardstockOpeningBalanceObserver;
use App\Observers\Cardstock\CardstockSkuBarcodeObserver;
use App\Observers\Cardstock\CardstockSkuMasterObserver;
use App\Observers\Cardstock\CardstockSkuUomObserver;
use App\Observers\Workspace\WorkspaceDocumentObserver;
use App\Observers\Workspace\WorkspaceDocumentCommentObserver;
use App\Observers\Workspace\WorkspaceDocumentTemplateObserver;
use App\Observers\Workspace\WorkspaceDocumentTypeHasTemplateObserver;
use App\Observers\Workspace\WorkspaceDocumentTypeObserver;
use App\Observers\Workspace\WorkspaceDocumentVersionObserver;
use App\Observers\Workspace\WorkspaceMessageObserver;
use App\Observers\Workspace\WorkspaceProjectModelHasRoleObserver;
use App\Observers\Workspace\WorkspaceProjectModuleObserver;
use App\Observers\Workspace\WorkspaceProjectObserver;
use App\Observers\Workspace\WorkspaceProjectGithubConfigObserver;
use App\Observers\Workspace\WorkspaceProjectPermissionObserver;
use App\Observers\Workspace\WorkspaceProjectRoleObserver;
use App\Observers\Workspace\WorkspaceSettingObserver;
use App\Observers\Workspace\WorkspaceSlaPolicyObserver;
use App\Observers\Workspace\WorkspaceSlaTierObserver;
use App\Observers\Workspace\WorkspaceTaskObserver;
use App\Services\SettingServices\FaceCade\UiTemplatingFacade;
use App\Services\WorkspaceServices\ProjectAuthorizationService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Standarisasi locale Carbon global sesuai config/app.php (default: id / Asia/Jakarta)
        $appLocale = (string) config('app.locale', 'id');
        Carbon::setLocale($appLocale);
        CarbonImmutable::setLocale($appLocale);

        Relation::morphMap([
            'App\Models\User' => User::class,
        ]);

        $this->loadMigrationsFrom(database_path('migrations/sql_server'));

        // Daftarkan Observer wajib per Model untuk pencatatan CRUD ke log_models
        App::observe(AppObserver::class);
        User::observe(UserObserver::class);
        Role::observe(RoleObserver::class);
        Permission::observe(PermissionObserver::class);
        Module::observe(ModuleObserver::class);

        // Workspace Fase 2 Observers
        WorkspaceProject::observe(WorkspaceProjectObserver::class);
        WorkspaceProjectGithubConfig::observe(WorkspaceProjectGithubConfigObserver::class);
        WorkspaceProjectModelHasRole::observe(WorkspaceProjectModelHasRoleObserver::class);
        WorkspaceProjectRole::observe(WorkspaceProjectRoleObserver::class);
        WorkspaceProjectModule::observe(WorkspaceProjectModuleObserver::class);
        WorkspaceProjectPermission::observe(WorkspaceProjectPermissionObserver::class);
        WorkspaceTask::observe(WorkspaceTaskObserver::class);
        WorkspaceSlaTier::observe(WorkspaceSlaTierObserver::class);
        WorkspaceSlaPolicy::observe(WorkspaceSlaPolicyObserver::class);
        WorkspaceBoard::observe(WorkspaceBoardObserver::class);
        WorkspaceBoardLink::observe(WorkspaceBoardLinkObserver::class);
        WorkspaceMessage::observe(WorkspaceMessageObserver::class);
        WorkspaceDocument::observe(WorkspaceDocumentObserver::class);
        WorkspaceDocumentType::observe(WorkspaceDocumentTypeObserver::class);
        WorkspaceCmsTemplate::observe(WorkspaceCmsTemplateObserver::class);
        WorkspaceDocumentTypeHasTemplate::observe(WorkspaceDocumentTypeHasTemplateObserver::class);
        WorkspaceDocumentComment::observe(WorkspaceDocumentCommentObserver::class);
        WorkspaceDocumentTemplate::observe(WorkspaceDocumentTemplateObserver::class);
        WorkspaceDocumentVersion::observe(WorkspaceDocumentVersionObserver::class);
        WorkspaceSetting::observe(WorkspaceSettingObserver::class);

        // App Monitoring Observers
        MonitoringDomain::observe(MonitoringDomainObserver::class);
        MonitoringServer::observe(MonitoringServerObserver::class);
        MonitoringDatabase::observe(MonitoringDatabaseObserver::class);
        MonitoringDatabaseServer::observe(MonitoringDatabaseServerObserver::class);
        MonitoringDatabaseSource::observe(MonitoringDatabaseSourceObserver::class);
        MonitoringDatabaseSpTemplate::observe(MonitoringDatabaseSpTemplateObserver::class);
        MonitoringDatabaseType::observe(MonitoringDatabaseTypeObserver::class);
        MonitoringTrafficEndpoint::observe(MonitoringTrafficEndpointObserver::class);

        // Master HR Observers
        Cabang::observe(CabangObserver::class);
        Departemen::observe(DepartemenObserver::class);
        Jabatan::observe(JabatanObserver::class);
        Karyawan::observe(KaryawanObserver::class);
        KaryawanCabang::observe(KaryawanCabangObserver::class);
        UserKaryawan::observe(UserKaryawanObserver::class);
        StatusKaryawan::observe(StatusKaryawanObserver::class);
        BranchRegion::observe(BranchRegionObserver::class);
        StatusKawin::observe(StatusKawinObserver::class);

        // Setting Observers
        SettingsUiTemplate::observe(SettingsUiTemplateObserver::class);
        SettingsUserProfile::observe(SettingsUserProfileObserver::class);

        // Cardstock Observers
        CardstockKategoriKegiatan::observe(CardstockKategoriKegiatanObserver::class);
        CardstockKategoriKegiatanRule::observe(CardstockKategoriKegiatanRuleObserver::class);
        CardstockSkuMaster::observe(CardstockSkuMasterObserver::class);
        CardstockSkuBarcode::observe(CardstockSkuBarcodeObserver::class);
        CardstockSkuUom::observe(CardstockSkuUomObserver::class);
        CardstockOpeningBalance::observe(CardstockOpeningBalanceObserver::class);
        CardstockCountingHeader::observe(CardstockCountingHeaderObserver::class);
        CardstockCountingDetail::observe(CardstockCountingDetailObserver::class);
        CardstockCountingAuditTrail::observe(CardstockCountingAuditTrailObserver::class);
        CardstockIdempotencyKey::observe(CardstockIdempotencyKeyObserver::class);

        // Inject konfigurasi UI View Templating aktif per App ($currentModule) ke layouts.app
        View::composer('layouts.app', function ($view): void {
            $data = $view->getData();
            $slug = strtolower((string) (request()->query('app') === 'cardstock'
                ? 'cardstock'
                : ($data['currentModule'] ?? 'workspace')));

            $res = UiTemplatingFacade::execute('get_resolved_template_by_app', ['app_slug' => $slug], false, false);
            $view->with('resolvedUiTemplate', $res['data'] ?? []);
        });

        // Implicitly grant "super admin" role all permissions (matching sdnportal)
        Gate::before(function ($user, $ability) {
            return $user->hasRole('super admin') ? true : null;
        });

        // Custom Blade directive: @canPermissionInProject('perm'|['perm1','perm2'], $projectId, $requireAll = false)
        Blade::if('canPermissionInProject', function (string|array $permissions, int|string|null $projectId = null, bool $requireAll = false) {
            $user = auth()->user();
            if (! $user) {
                return false;
            }

            $pid = (int) ($projectId ?? request()->query('project_id', 0));

            return app(ProjectAuthorizationService::class)->canPermissionInProject($user, $pid, $permissions, $requireAll);
        });
    }
}
