<?php

use App\Http\Controllers\AppLauncher\AppLauncherController;
use App\Http\Controllers\Cardstock\CategoriesController as CardstockCategoriesController;
use App\Http\Controllers\Cardstock\DashboardController as CardstockDashboardController;
use App\Http\Controllers\Cardstock\ItemsController as CardstockItemsController;
use App\Http\Controllers\Cardstock\MutationsController as CardstockMutationsController;
use App\Http\Controllers\Cardstock\OpeningBalanceController as CardstockOpeningBalanceController;
use App\Http\Controllers\Cardstock\ScannerController as CardstockScannerController;
use App\Http\Controllers\Cardstock\ScansController as CardstockScansController;
use App\Http\Controllers\Master\ActiveAuthorizationController;
use App\Http\Controllers\Master\AppController;
use App\Http\Controllers\Master\BranchRegionController;
use App\Http\Controllers\Master\CabangController;
use App\Http\Controllers\Master\DashboardController as MasterDashboardController;
use App\Http\Controllers\Master\DepartemenController;
use App\Http\Controllers\Master\JabatanController;
use App\Http\Controllers\Master\KaryawanController;
use App\Http\Controllers\Master\ModuleController;
use App\Http\Controllers\Master\PermissionController;
use App\Http\Controllers\Master\ProjectActiveAuthorizationController;
use App\Http\Controllers\Master\ProjectModuleController;
use App\Http\Controllers\Master\ProjectPermissionController;
use App\Http\Controllers\Master\ProjectRoleController;
use App\Http\Controllers\Master\RoleController;
use App\Http\Controllers\Master\SlaTierController;
use App\Http\Controllers\Master\StatusKaryawanController;
use App\Http\Controllers\Master\StatusKawinController;
use App\Http\Controllers\Master\UsersController;
use App\Http\Controllers\Monitoring\ArchitectureController as MonitoringArchitectureController;
use App\Http\Controllers\Monitoring\DashboardController as MonitoringDashboardController;
use App\Http\Controllers\Monitoring\DatabaseController;
use App\Http\Controllers\Monitoring\DomainsController;
use App\Http\Controllers\Monitoring\LogController as MonitoringLogController;
use App\Http\Controllers\Monitoring\NetworkDashboardController;
use App\Http\Controllers\Monitoring\ServersController;
use App\Http\Controllers\Monitoring\TrafficController;
use App\Http\Controllers\Setting\AccountController;
use App\Http\Controllers\Setting\AccountSecurityController;
use App\Http\Controllers\Setting\UiTemplatingController;
use App\Http\Controllers\Workspace\BoardController;
use App\Http\Controllers\Workspace\CalendarTimelineController;
use App\Http\Controllers\Workspace\CategoryStatusController;
use App\Http\Controllers\Workspace\CmsController;
use App\Http\Controllers\Workspace\DashboardController as WorkspaceDashboardController;
use App\Http\Controllers\Workspace\Documentation\BlueprintsController;
use App\Http\Controllers\Workspace\Documentation\BrdController;
use App\Http\Controllers\Workspace\Documentation\DocumentCommentController;
use App\Http\Controllers\Workspace\Documentation\DocumentTemplateController;
use App\Http\Controllers\Workspace\Documentation\ErdController;
use App\Http\Controllers\Workspace\Documentation\FsdController;
use App\Http\Controllers\Workspace\Documentation\PrdController;
use App\Http\Controllers\Workspace\Documentation\TrackingVersionController;
use App\Http\Controllers\Workspace\KanbanProjectController;
use App\Http\Controllers\Workspace\KanbanTaskController;
use App\Http\Controllers\Workspace\MessagesController;
use App\Http\Controllers\Workspace\SettingController as WorkspaceSettingController;
use App\Http\Controllers\Workspace\SlaController;
use App\Http\Controllers\Workspace\TeamsController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // =========================================================================
    // ROOT, APP LAUNCHER & SHARED MEDIA (BEBAS AUTORISASI MODUL)
    // =========================================================================
    // Root "/" diarahkan ke App Launcher netral (/applauncher) yang hanya membutuhkan middleware "auth"
    // agar seluruh akun terautentikasi selalu punya halaman awal tanpa risiko 403 pasca-login.
    Route::get('/', fn () => redirect()->route('applauncher.index'));
    Route::get('/applauncher', [AppLauncherController::class, 'index'])->name('applauncher.index');
    Route::get('/media/avatar', [AccountController::class, 'avatarShow'])->name('setting.account.avatar.show');

    // =========================================================================
    // APP GROUP 1: WORKSPACE (/workspace/*)
    // =========================================================================
    Route::prefix('workspace')->group(function () {
        // [ENTRY POINT] App Launcher khusus Workspace (OR-logic via AppLandingResolver)
        Route::get('/', [AppLauncherController::class, 'appEntry'])
            ->defaults('appKey', 'workspace')
            ->name('workspace.entry');

        // ---------------------------------------------------------------------
        // SECTION FE (View Halaman, Partial Async & Download)
        // ---------------------------------------------------------------------

        // Dashboard Workspace
        Route::get('/dashboard', [WorkspaceDashboardController::class, 'index'])->can('workspace.dashboard.view')->name('workspace.dashboard');
        Route::get('/dashboard/async', [WorkspaceDashboardController::class, 'indexAsync'])->name('workspace.dashboard.async');

        // Kanban Project
        Route::get('/kanban-project', [KanbanProjectController::class, 'index'])->can('workspace.kanban-project.view')->name('workspace.kanban-project');
        Route::get('/kanban-project/export', [KanbanProjectController::class, 'export'])->can('workspace.kanban-project.view')->name('workspace.kanban-project.export');
        Route::get('/kanban-project/kanban-board-async', [KanbanProjectController::class, 'kanbanBoardAsync'])
            ->can('workspace.kanban-project.kanban-board.view')
            ->name('workspace.kanban-project.kanban-board.async');
        Route::get('/kanban-project/board-list-async', [KanbanProjectController::class, 'boardListAsync'])
            ->can('workspace.kanban-project.board-list.view')
            ->name('workspace.kanban-project.board-list.async');
        Route::get('/kanban-project/dashboard-async', [KanbanProjectController::class, 'dashboardAsync'])
            ->can('workspace.kanban-project.dashboard.view')
            ->name('workspace.kanban-project.dashboard.async');
        Route::get('/kanban-project/timeline-async', [KanbanProjectController::class, 'timelineAsync'])
            ->can('workspace.kanban-project.calendar-timeline.view')
            ->name('workspace.kanban-project.timeline.async');
        Route::get('/kanban-project/role-permissions-async', [KanbanProjectController::class, 'rolePermissionsHubAsync'])
            ->can('workspace.kanban-project.role-permission.view')
            ->name('workspace.kanban-project.role-permissions.async');
        Route::get('/kanban-project/{project}/delete-impact', [KanbanProjectController::class, 'deleteImpact'])
            ->can('workspace.kanban-project.delete')
            ->name('workspace.kanban-project.delete-impact');

        // Kanban Task
        Route::get('/kanban-task', [KanbanTaskController::class, 'index'])->can('workspace.kanban-task.view')->name('workspace.kanban-task');
        Route::get('/kanban-task/export', [KanbanTaskController::class, 'exportProject'])->can('workspace.kanban-task.view')->name('workspace.kanban-task.export');
        Route::get('/kanban-task/documents/{document}/download', [KanbanTaskController::class, 'downloadDocument'])->can('workspace.kanban-task.view')->name('workspace.kanban-task.documents.download');
        Route::get('/kanban-task/documents/{document}/preview', [KanbanTaskController::class, 'previewDocument'])->name('workspace.kanban-task.documents.preview');
        Route::get('/kanban-task/kanban-board-async', [KanbanTaskController::class, 'kanbanBoardAsync'])
            ->middleware('project.can:kanban-board.view')
            ->name('workspace.kanban-task.kanban-board.async');
        Route::get('/kanban-task/board-list-async', [KanbanTaskController::class, 'boardListAsync'])
            ->middleware('project.can:board-list.view')
            ->name('workspace.kanban-task.board-list.async');
        Route::get('/kanban-task/timeline-async', [KanbanTaskController::class, 'timelineAsync'])
            ->middleware('project.can:calendar-timeline.view')
            ->name('workspace.kanban-task.timeline.async');
        Route::get('/kanban-task/dashboard-async', [KanbanTaskController::class, 'dashboardAsync'])
            ->middleware('project.can:dashboard.view')
            ->name('workspace.kanban-task.dashboard.async');
        Route::get('/kanban-task/sprint-analytics', [KanbanTaskController::class, 'sprintAnalyticsAsync'])
            ->middleware('project.can:sprint-analytics.view')
            ->name('workspace.kanban-task.sprint-analytics');
        Route::get('/kanban-task/documents-async', [KanbanTaskController::class, 'documentsAsync'])
            ->middleware('project.can:documentation.view')
            ->name('workspace.kanban-task.documents.async');
        Route::get('/kanban-task/documentation-hub-async', [KanbanTaskController::class, 'documentationHubAsync'])
            ->middleware('project.can:documentation.view')
            ->name('workspace.kanban-task.documentation-hub.async');
        Route::get('/kanban-task/boards-async', [KanbanTaskController::class, 'boardsAsync'])
            ->middleware('project.can:board-whiteboard.view')
            ->name('workspace.kanban-task.boards.async');
        Route::get('/kanban-task/teams-hub-async', [KanbanTaskController::class, 'teamsHubAsync'])
            ->middleware('project.can:teams.view')
            ->name('workspace.kanban-task.teams-hub.async');
        Route::get('/kanban-task/whiteboard-hub-async', [KanbanTaskController::class, 'whiteboardHubAsync'])
            ->middleware('project.can:board-whiteboard.view')
            ->name('workspace.kanban-task.whiteboard-hub.async');
        Route::get('/kanban-task/setting-async', [KanbanTaskController::class, 'settingAsync'])
            ->middleware('project.can:setting.view')
            ->name('workspace.kanban-task.setting.async');
        Route::get('/kanban-task/github-async', [KanbanTaskController::class, 'githubAsync'])
            ->middleware('project.can:github-stream.view')
            ->name('workspace.kanban-task.github.async');
        Route::get('/kanban-task/overview-async', [KanbanTaskController::class, 'overviewAsync'])
            ->middleware('project.can:overview.view')
            ->name('workspace.kanban-task.overview.async');

        // Calendar & Timeline
        Route::get('/calendar-timeline', [CalendarTimelineController::class, 'index'])->can('workspace.calendar-timeline.view')->name('workspace.calendar-timeline');
        Route::get('/timeline', fn () => redirect()->route('workspace.calendar-timeline'))->can('workspace.calendar-timeline.view')->name('workspace.timeline');

        // Category Status
        Route::get('/category-status', [CategoryStatusController::class, 'index'])->can('workspace.category-status.view')->name('workspace.category-status');
        Route::get('/category-status/async', [CategoryStatusController::class, 'indexAsync'])->name('workspace.category-status.async');

        // Teams
        Route::get('/teams', [TeamsController::class, 'index'])->can('workspace.teams.view')->name('workspace.teams');
        Route::get('/teams/async', [TeamsController::class, 'indexAsync'])
            ->middleware('project.can:teams.view')
            ->name('workspace.teams.async');
        Route::get('/teams/role-permissions-async', [TeamsController::class, 'rolePermissionsAsync'])->name('workspace.teams.role-permissions.async');
        Route::get('/teams/search-users', [TeamsController::class, 'searchUsers'])->name('workspace.teams.search-users');

        // SLA Tracker
        Route::get('/sla', [SlaController::class, 'index'])->can('workspace.sla.view')->name('workspace.sla');
        Route::get('/sla/async', [SlaController::class, 'indexAsync'])->name('workspace.sla.async');

        // Board (Whiteboard)
        Route::get('/board', [BoardController::class, 'index'])->can('workspace.board.view')->name('workspace.board');
        Route::get('/board/async', [BoardController::class, 'indexAsync'])
            ->middleware('project.can:board-whiteboard.view')
            ->name('workspace.board.async');

        // Messages & Setting
        Route::get('/messages', [MessagesController::class, 'index'])->can('workspace.messages.view')->name('workspace.messages');
        Route::get('/messages/async', [MessagesController::class, 'indexAsync'])->name('workspace.messages.async');
        Route::get('/setting', [WorkspaceSettingController::class, 'index'])->can('workspace.setting.view')->name('workspace.setting');

        // Documentation Suite (FE)
        Route::prefix('documentation')->group(function () {
            Route::get('/documents/{document}/view', [KanbanTaskController::class, 'showDocument'])->name('workspace.documentation.documents.show');
            Route::get('/asset-modal-files', [KanbanTaskController::class, 'assetModalFiles'])->name('workspace.documentation.asset-modal-files');
            Route::get('/templates', [KanbanTaskController::class, 'documentTemplates'])->name('workspace.documentation.templates');

            Route::get('/brd', [BrdController::class, 'index'])->can('workspace.documentation.brd.view')->name('workspace.documentation.brd');
            Route::get('/brd/async', [BrdController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.brd.async');

            Route::get('/fsd', [FsdController::class, 'index'])->can('workspace.documentation.fsd.view')->name('workspace.documentation.fsd');
            Route::get('/fsd/async', [FsdController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.fsd.async');

            Route::get('/prd', [PrdController::class, 'index'])->can('workspace.documentation.prd.view')->name('workspace.documentation.prd');
            Route::get('/prd/async', [PrdController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.prd.async');

            Route::get('/erd', [ErdController::class, 'index'])->can('workspace.documentation.erd.view')->name('workspace.documentation.erd');
            Route::get('/erd/async', [ErdController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.erd.async');

            Route::get('/blueprints', [BlueprintsController::class, 'index'])->can('workspace.documentation.blueprints.view')->name('workspace.documentation.blueprints');
            Route::get('/blueprints/async', [BlueprintsController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.blueprints.async');

            Route::get('/tracking-version', [TrackingVersionController::class, 'index'])->can('workspace.documentation.tracking-version.view')->name('workspace.documentation.tracking-version');
            Route::get('/tracking-version/async', [TrackingVersionController::class, 'indexAsync'])->middleware('project.can:documentation.view')->name('workspace.documentation.tracking-version.async');

            Route::get('/document-templates', [DocumentTemplateController::class, 'index'])->can('workspace.documentation.templates.view')->name('workspace.documentation.document-templates');
            Route::get('/document-templates/async', [DocumentTemplateController::class, 'indexAsync'])->can('workspace.documentation.templates.view')->name('workspace.documentation.document-templates.async');

            Route::get('/comments/async', [DocumentCommentController::class, 'indexAsync'])->name('workspace.documentation.comments.async');
            Route::get('/comments/{comment}/async', [DocumentCommentController::class, 'itemAsync'])->name('workspace.documentation.comments.item-async');

            // Documentation Suite (BE - API-DATA)
            Route::prefix('api-data')->group(function () {
                Route::post('/brd', [BrdController::class, 'store'])->name('workspace.documentation.brd.store');
                Route::put('/brd/{document}', [BrdController::class, 'update'])->name('workspace.documentation.brd.update');
                Route::delete('/brd/{document}', [BrdController::class, 'destroy'])->name('workspace.documentation.brd.destroy');

                Route::post('/fsd', [FsdController::class, 'store'])->name('workspace.documentation.fsd.store');
                Route::put('/fsd/{document}', [FsdController::class, 'update'])->name('workspace.documentation.fsd.update');
                Route::delete('/fsd/{document}', [FsdController::class, 'destroy'])->name('workspace.documentation.fsd.destroy');

                Route::post('/prd', [PrdController::class, 'store'])->name('workspace.documentation.prd.store');
                Route::put('/prd/{document}', [PrdController::class, 'update'])->name('workspace.documentation.prd.update');
                Route::delete('/prd/{document}', [PrdController::class, 'destroy'])->name('workspace.documentation.prd.destroy');

                Route::post('/erd', [ErdController::class, 'store'])->name('workspace.documentation.erd.store');
                Route::put('/erd/{document}', [ErdController::class, 'update'])->name('workspace.documentation.erd.update');
                Route::delete('/erd/{document}', [ErdController::class, 'destroy'])->name('workspace.documentation.erd.destroy');

                Route::post('/blueprints', [BlueprintsController::class, 'store'])->name('workspace.documentation.blueprints.store');
                Route::put('/blueprints/{document}', [BlueprintsController::class, 'update'])->name('workspace.documentation.blueprints.update');
                Route::delete('/blueprints/{document}', [BlueprintsController::class, 'destroy'])->name('workspace.documentation.blueprints.destroy');

                Route::put('/documents/{document}/content', [KanbanTaskController::class, 'updateDocumentContent'])->name('workspace.documentation.documents.update-content');

                Route::post('/document-templates', [DocumentTemplateController::class, 'store'])->name('workspace.documentation.document-templates.store');
                Route::put('/document-templates/{template}', [DocumentTemplateController::class, 'update'])->name('workspace.documentation.document-templates.update');
                Route::post('/document-templates/{template}/clone', [DocumentTemplateController::class, 'clone'])->name('workspace.documentation.document-templates.clone');
                Route::delete('/document-templates/{template}', [DocumentTemplateController::class, 'destroy'])->name('workspace.documentation.document-templates.destroy');

                Route::post('/tracking-version/bump', [TrackingVersionController::class, 'bumpVersion'])->name('workspace.documentation.tracking-version.bump');

                Route::post('/comments', [DocumentCommentController::class, 'store'])->name('workspace.documentation.comments.store');
                Route::put('/comments/{comment}', [DocumentCommentController::class, 'update'])->name('workspace.documentation.comments.update');
                Route::patch('/comments/{comment}/resolve', [DocumentCommentController::class, 'toggleResolve'])->name('workspace.documentation.comments.resolve');
                Route::delete('/comments/{comment}', [DocumentCommentController::class, 'destroy'])->name('workspace.documentation.comments.destroy');
            });
        });

        // Unified CMS Studio (FE & BE)
        Route::get('/cms/{doc_source}/{doc_type}', [CmsController::class, 'editor'])->name('workspace.cms.editor');
        Route::put('/cms/api-data/{doc_source}/{doc_type}/content', [CmsController::class, 'updateContent'])->name('workspace.cms.update-content');

        // ---------------------------------------------------------------------
        // SECTION BE (Service Mutasi Data api-data)
        // ---------------------------------------------------------------------
        Route::prefix('api-data')->group(function () {
            // Kanban Project
            Route::post('/kanban-project', [KanbanProjectController::class, 'store'])->name('workspace.kanban-project.store');
            Route::put('/kanban-project/{project}', [KanbanProjectController::class, 'update'])->name('workspace.kanban-project.update');
            Route::patch('/kanban-project/{project}/status', [KanbanProjectController::class, 'updateStatus'])->name('workspace.kanban-project.status');
            Route::delete('/kanban-project/{project}', [KanbanProjectController::class, 'destroy'])->name('workspace.kanban-project.destroy');

            // Kanban Task
            Route::post('/kanban-task', [KanbanTaskController::class, 'store'])->name('workspace.kanban-task.store');
            Route::post('/kanban-task/documents', [KanbanTaskController::class, 'storeDocument'])->name('workspace.kanban-task.documents.store');
            Route::post('/kanban-task/github/sync', [KanbanTaskController::class, 'syncGithubStream'])
                ->middleware('project.can:github-stream.sync')
                ->name('workspace.kanban-task.github.sync');
            Route::post('/kanban-task/github/config', [KanbanTaskController::class, 'saveGithubConfig'])
                ->middleware('project.can:github-stream.sync')
                ->name('workspace.kanban-task.github.config');
            Route::delete('/kanban-task/documents/{document}', [KanbanTaskController::class, 'destroyDocument'])->name('workspace.kanban-task.documents.destroy');
            Route::put('/kanban-task/{task}', [KanbanTaskController::class, 'update'])->name('workspace.kanban-task.update');
            Route::patch('/kanban-task/{task}/status', [KanbanTaskController::class, 'updateStatus'])->name('workspace.kanban-task.status');
            Route::patch('/kanban-task/{task}/subtask', [KanbanTaskController::class, 'toggleSubtask'])->name('workspace.kanban-task.subtask');
            Route::delete('/kanban-task/{task}', [KanbanTaskController::class, 'destroy'])->name('workspace.kanban-task.destroy');

            // Calendar & Timeline
            Route::patch('/calendar-timeline/schedule', [CalendarTimelineController::class, 'updateSchedule'])->name('workspace.calendar-timeline.schedule');

            // Teams
            Route::post('/teams/role-permissions', [TeamsController::class, 'syncRolePermissions'])->name('workspace.teams.role-permissions.sync');
            Route::post('/teams', [TeamsController::class, 'store'])->name('workspace.teams.store');
            Route::put('/teams/{member}', [TeamsController::class, 'update'])->name('workspace.teams.update');
            Route::delete('/teams/{member}', [TeamsController::class, 'destroy'])->name('workspace.teams.destroy');

            // SLA Tracker
            Route::post('/sla', [SlaController::class, 'store'])->name('workspace.sla.store');
            Route::put('/sla/{policy}', [SlaController::class, 'update'])->name('workspace.sla.update');
            Route::delete('/sla/{policy}', [SlaController::class, 'destroy'])->name('workspace.sla.destroy');

            // Board Whiteboard
            Route::post('/board', [BoardController::class, 'store'])->name('workspace.board.store');
            Route::put('/board/{board}', [BoardController::class, 'update'])->name('workspace.board.update');
            Route::delete('/board/{board}', [BoardController::class, 'destroy'])->name('workspace.board.destroy');

            // Messages & Setting
            Route::post('/messages', [MessagesController::class, 'store'])->name('workspace.messages.store');
            Route::delete('/messages/{message}', [MessagesController::class, 'destroy'])->name('workspace.messages.destroy');
            Route::put('/setting', [WorkspaceSettingController::class, 'update'])->name('workspace.setting.update');
        });
    });

    // =========================================================================
    // APP GROUP 2: MONITORING (/monitoring/*)
    // =========================================================================
    Route::prefix('monitoring')->group(function () {
        // [ENTRY POINT] App Launcher khusus Monitoring (OR-logic via AppLandingResolver)
        Route::get('/', [AppLauncherController::class, 'appEntry'])
            ->defaults('appKey', 'monitoring')
            ->name('monitoring.entry');

        // ---------------------------------------------------------------------
        // SECTION FE (View Halaman, Partial Async & Export)
        // ---------------------------------------------------------------------
        Route::get('/dashboard', [MonitoringDashboardController::class, 'index'])->can('monitoring.dashboard.view')->name('monitoring.dashboard');
        Route::get('/dashboard/async', [MonitoringDashboardController::class, 'indexAsync'])->can('monitoring.dashboard.view')->name('monitoring.dashboard.async');

        // Architecture & Database Mapping Documentation (Live Discovery)
        Route::get('/architecture', [MonitoringArchitectureController::class, 'index'])->can('monitoring.dashboard.view')->name('monitoring.architecture');
        Route::get('/architecture/async', [MonitoringArchitectureController::class, 'indexAsync'])->can('monitoring.dashboard.view')->name('monitoring.architecture.async');

        // Network Module (Dashboard, Servers, Traffic, Domains)
        Route::get('/network', fn () => redirect()->route('monitoring.network.dashboard'))->name('monitoring.network');
        Route::get('/network/dashboard', [NetworkDashboardController::class, 'index'])->can('monitoring.dashboard.view')->name('monitoring.network.dashboard');
        Route::get('/network/dashboard/async', [NetworkDashboardController::class, 'indexAsync'])->can('monitoring.dashboard.view')->name('monitoring.network.dashboard.async');
        Route::get('/network/servers', [ServersController::class, 'index'])->can('monitoring.servers.view')->name('monitoring.servers');
        Route::get('/network/servers/async', [ServersController::class, 'indexAsync'])->can('monitoring.servers.view')->name('monitoring.servers.async');
        Route::get('/network/traffic', [TrafficController::class, 'index'])->can('monitoring.traffic.view')->name('monitoring.traffic');
        Route::get('/network/traffic/async', [TrafficController::class, 'indexAsync'])->can('monitoring.traffic.view')->name('monitoring.traffic.async');
        Route::get('/network/domains', [DomainsController::class, 'index'])->can('monitoring.domains.view')->name('monitoring.domains');
        Route::get('/network/domains/async', [DomainsController::class, 'indexAsync'])->can('monitoring.domains.view')->name('monitoring.domains.async');

        // Legacy redirects ke /monitoring/network/*
        Route::get('/servers', fn () => redirect()->route('monitoring.servers'));
        Route::get('/traffic', fn () => redirect()->route('monitoring.traffic'));
        Route::get('/domains', fn () => redirect()->route('monitoring.domains'));

        // Database Monitoring
        Route::get('/database', [DatabaseController::class, 'index'])->can('monitoring.database.view')->name('monitoring.database');
        Route::get('/database/dashboard', [DatabaseController::class, 'index'])->defaults('section', 'dashboard')->can('monitoring.database.view')->name('monitoring.database.dashboard');
        Route::get('/database/connections', [DatabaseController::class, 'index'])->defaults('section', 'connections')->can('monitoring.database.view')->name('monitoring.database.connections');
        Route::get('/database/sources', [DatabaseController::class, 'index'])->defaults('section', 'sources')->can('monitoring.database.view')->name('monitoring.database.sources');
        Route::get('/database/sp-templates', [DatabaseController::class, 'index'])->defaults('section', 'sp-templates')->can('monitoring.database.view')->name('monitoring.database.sp-templates');
        Route::get('/database/async', [DatabaseController::class, 'indexAsync'])->can('monitoring.database.view')->name('monitoring.database.async');
        Route::get('/database/export', [DatabaseController::class, 'export'])->can('monitoring.database.view')->name('monitoring.database.export');

        // Logs (Log Model, Log Services, Log Login)
        Route::get('/logs/models', [MonitoringLogController::class, 'models'])->can('monitoring.logs.models.view')->name('monitoring.logs.models');
        Route::get('/logs/models/async', [MonitoringLogController::class, 'modelsAsync'])->can('monitoring.logs.models.view')->name('monitoring.logs.models.async');
        Route::get('/logs/services', [MonitoringLogController::class, 'services'])->can('monitoring.logs.services.view')->name('monitoring.logs.services');
        Route::get('/logs/services/async', [MonitoringLogController::class, 'servicesAsync'])->can('monitoring.logs.services.view')->name('monitoring.logs.services.async');
        Route::get('/logs/logins', [MonitoringLogController::class, 'logins'])->can('monitoring.logs.logins.view')->name('monitoring.logs.logins');
        Route::get('/logs/logins/async', [MonitoringLogController::class, 'loginsAsync'])->can('monitoring.logs.logins.view')->name('monitoring.logs.logins.async');

        // ---------------------------------------------------------------------
        // SECTION BE (Service Mutasi Data api-data)
        // ---------------------------------------------------------------------
        Route::prefix('api-data')->group(function () {
            Route::post('/sync-workspace', [MonitoringDashboardController::class, 'syncWorkspace'])->name('monitoring.sync-workspace');

            // Domains
            Route::post('/domains', [DomainsController::class, 'store'])->name('monitoring.domains.store');
            Route::get('/domains/{id}/delete-impact', [DomainsController::class, 'deleteImpact'])->name('monitoring.domains.delete-impact');
            Route::put('/domains/{id}', [DomainsController::class, 'update'])->name('monitoring.domains.update');
            Route::delete('/domains/{id}', [DomainsController::class, 'destroy'])->name('monitoring.domains.destroy');
            Route::post('/domains/{id}/ping', [DomainsController::class, 'ping'])->name('monitoring.domains.ping');
            Route::post('/domains/{id}/whois', [DomainsController::class, 'whois'])->name('monitoring.domains.whois');
            Route::post('/domains/scan-ssl', [DomainsController::class, 'scanSsl'])->name('monitoring.domains.scan-ssl');

            // Servers
            Route::post('/servers', [ServersController::class, 'store'])->name('monitoring.servers.store');
            Route::put('/servers/{id}', [ServersController::class, 'update'])->name('monitoring.servers.update');
            Route::delete('/servers/{id}', [ServersController::class, 'destroy'])->name('monitoring.servers.destroy');

            // Database
            Route::post('/database', [DatabaseController::class, 'store'])->name('monitoring.database.store');
            Route::put('/database/{id}', [DatabaseController::class, 'update'])->name('monitoring.database.update');
            Route::delete('/database/{id}', [DatabaseController::class, 'destroy'])->name('monitoring.database.destroy');
            Route::post('/database/sources', [DatabaseController::class, 'addDatabase'])->name('monitoring.database.sources.store');
            Route::put('/database/sources/{id}', [DatabaseController::class, 'updateDatabase'])->name('monitoring.database.sources.update');
            Route::post('/database/sources/sync/{id?}', [DatabaseController::class, 'syncDatabase'])->name('monitoring.database.sources.sync');
            Route::delete('/database/sources/{id}', [DatabaseController::class, 'destroyDatabase'])->name('monitoring.database.sources.destroy');
            Route::post('/database/servers', [DatabaseController::class, 'storeServer'])->name('monitoring.database.servers.store');
            Route::put('/database/servers/{id}', [DatabaseController::class, 'updateServer'])->name('monitoring.database.servers.update');
            Route::delete('/database/servers/{id}', [DatabaseController::class, 'destroyServer'])->name('monitoring.database.servers.destroy');
            Route::post('/database/sp-templates', [DatabaseController::class, 'storeSpTemplate'])->name('monitoring.database.sp-templates.store');
            Route::put('/database/sp-templates/{id}', [DatabaseController::class, 'updateSpTemplate'])->name('monitoring.database.sp-templates.update');
            Route::delete('/database/sp-templates/{id}', [DatabaseController::class, 'destroySpTemplate'])->name('monitoring.database.sp-templates.destroy');
            Route::post('/database/types', [DatabaseController::class, 'storeType'])->name('monitoring.database.types.store');
            Route::put('/database/types/{id}', [DatabaseController::class, 'updateType'])->name('monitoring.database.types.update');
            Route::delete('/database/types/{id}', [DatabaseController::class, 'destroyType'])->name('monitoring.database.types.destroy');

            // Traffic API
            Route::post('/traffic', [TrafficController::class, 'store'])->name('monitoring.traffic.store');
            Route::put('/traffic/{id}', [TrafficController::class, 'update'])->name('monitoring.traffic.update');
            Route::delete('/traffic/{id}', [TrafficController::class, 'destroy'])->name('monitoring.traffic.destroy');
            Route::post('/traffic/{id}/test-request', [TrafficController::class, 'testRequest'])->name('monitoring.traffic.test-request');
        });
    });

    // =========================================================================
    // APP GROUP 3: MASTER DATA, HR, RBAC & MASTER CARDSTOCK (/master/*)
    // =========================================================================
    Route::prefix('master')->group(function () {
        // [ENTRY POINT] App Launcher khusus Master (OR-logic via AppLandingResolver)
        Route::get('/', [AppLauncherController::class, 'appEntry'])
            ->defaults('appKey', 'master')
            ->name('master.entry');

        // ---------------------------------------------------------------------
        // SECTION FE (View Halaman & Partial Async)
        // ---------------------------------------------------------------------
        Route::get('/dashboard', [MasterDashboardController::class, 'index'])->can('master.dashboard.view')->name('master.dashboard');
        Route::get('/dashboard/async', [MasterDashboardController::class, 'indexAsync'])->name('master.dashboard.async');

        // RBAC Global
        Route::get('/role', [RoleController::class, 'index'])->can('master.role.view')->name('master.role');
        Route::get('/role/{id}/createrolepermission', [RoleController::class, 'createRolePermission'])->can('master.role.permission')->name('master.role.createrolepermission');
        Route::get('/role/async', [RoleController::class, 'indexAsync'])->name('master.role.async');

        Route::get('/app', [AppController::class, 'index'])->can('master.app.view')->name('master.app');
        Route::get('/app/async', [AppController::class, 'indexAsync'])->name('master.app.async');

        Route::get('/permission', [PermissionController::class, 'index'])->can('master.permission.view')->name('master.permission');
        Route::get('/permission/async', [PermissionController::class, 'indexAsync'])->name('master.permission.async');

        Route::get('/module', [ModuleController::class, 'index'])->can('master.module.view')->name('master.module');
        Route::get('/module/async', [ModuleController::class, 'indexAsync'])->name('master.module.async');

        Route::get('/users', [UsersController::class, 'index'])->can('master.users.view')->name('master.users');
        Route::get('/users/async', [UsersController::class, 'indexAsync'])->name('master.users.async');

        Route::get('/active-authorization', [ActiveAuthorizationController::class, 'index'])->can('master.active-authorization.view')->name('master.active-authorization');
        Route::get('/active-authorization/async', [ActiveAuthorizationController::class, 'indexAsync'])->name('master.active-authorization.async');

        // Project RBAC (Workspace)
        Route::get('/project-role', [ProjectRoleController::class, 'index'])->can('master.project-role.view')->name('master.project-role');
        Route::get('/project-role/async', [ProjectRoleController::class, 'indexAsync'])->can('master.project-role.view')->name('master.project-role.async');
        Route::get('/project-role/{id}/createrolepermission', [ProjectRoleController::class, 'createRolePermission'])->can('master.project-role.permission')->name('master.project-role.createrolepermission');

        Route::get('/project-module', [ProjectModuleController::class, 'index'])->can('master.project-module.view')->name('master.project-module');
        Route::get('/project-module/async', [ProjectModuleController::class, 'indexAsync'])->can('master.project-module.view')->name('master.project-module.async');

        Route::get('/project-permission', [ProjectPermissionController::class, 'index'])->can('master.project-permission.view')->name('master.project-permission');
        Route::get('/project-permission/async', [ProjectPermissionController::class, 'indexAsync'])->can('master.project-permission.view')->name('master.project-permission.async');

        Route::get('/project-active-authorization', [ProjectActiveAuthorizationController::class, 'index'])->can('master.project-active-authorization.view')->name('master.project-active-authorization');
        Route::get('/project-active-authorization/async', [ProjectActiveAuthorizationController::class, 'indexAsync'])->can('master.project-active-authorization.view')->name('master.project-active-authorization.async');

        // SLA Tier
        Route::get('/sla-tier', [SlaTierController::class, 'index'])->can('master.sla-tier.view')->name('master.sla-tier');
        Route::get('/sla-tier/async', [SlaTierController::class, 'indexAsync'])->can('master.sla-tier.view')->name('master.sla-tier.async');

        // Master HR & Organisasi
        Route::get('/cabang', [CabangController::class, 'index'])->can('master.cabang.view')->name('master.cabang');
        Route::get('/cabang/async', [CabangController::class, 'indexAsync'])->can('master.cabang.view')->name('master.cabang.async');

        Route::get('/departemen', [DepartemenController::class, 'index'])->can('master.departemen.view')->name('master.departemen');
        Route::get('/departemen/async', [DepartemenController::class, 'indexAsync'])->can('master.departemen.view')->name('master.departemen.async');

        Route::get('/jabatan', [JabatanController::class, 'index'])->can('master.jabatan.view')->name('master.jabatan');
        Route::get('/jabatan/async', [JabatanController::class, 'indexAsync'])->can('master.jabatan.view')->name('master.jabatan.async');

        Route::get('/karyawan', [KaryawanController::class, 'index'])->can('master.karyawan.view')->name('master.karyawan');
        Route::get('/karyawan/async', [KaryawanController::class, 'indexAsync'])->can('master.karyawan.view')->name('master.karyawan.async');

        Route::get('/status-karyawan', [StatusKaryawanController::class, 'index'])->can('master.status-karyawan.view')->name('master.status-karyawan');
        Route::get('/status-karyawan/async', [StatusKaryawanController::class, 'indexAsync'])->can('master.status-karyawan.view')->name('master.status-karyawan.async');

        Route::get('/branch-region', [BranchRegionController::class, 'index'])->can('master.branch-region.view')->name('master.branch-region');
        Route::get('/branch-region/async', [BranchRegionController::class, 'indexAsync'])->can('master.branch-region.view')->name('master.branch-region.async');

        Route::get('/status-kawin', [StatusKawinController::class, 'index'])->can('master.status-kawin.view')->name('master.status-kawin');
        Route::get('/status-kawin/async', [StatusKawinController::class, 'indexAsync'])->can('master.status-kawin.view')->name('master.status-kawin.async');

        // Master Cardstock (Items, Categories & Rules, Opening Balances)
        Route::prefix('cardstock')->group(function () {
            Route::get('/items', [CardstockItemsController::class, 'index'])->can('master.cardstock-items.view')->name('cardstock.items');
            Route::get('/items/async', [CardstockItemsController::class, 'indexAsync'])->can('master.cardstock-items.view')->name('cardstock.items.async');

            Route::get('/categories', [CardstockCategoriesController::class, 'index'])->can('master.cardstock-categories.view')->name('cardstock.categories');
            Route::get('/categories/async', [CardstockCategoriesController::class, 'indexAsync'])->can('master.cardstock-categories.view')->name('cardstock.categories.async');

            Route::get('/opening-balances', [CardstockOpeningBalanceController::class, 'index'])->can('master.cardstock-opening-balance.view')->name('cardstock.opening-balances');
            Route::get('/opening-balances/async', [CardstockOpeningBalanceController::class, 'indexAsync'])->can('master.cardstock-opening-balance.view')->name('cardstock.opening-balances.async');
        });

        // ---------------------------------------------------------------------
        // SECTION BE (Service Mutasi Data api-data)
        // ---------------------------------------------------------------------
        Route::prefix('api-data')->group(function () {
            // RBAC Global
            Route::post('/role', [RoleController::class, 'store'])->name('master.role.store');
            Route::put('/role/{role}', [RoleController::class, 'update'])->name('master.role.update');
            Route::delete('/role/{role}', [RoleController::class, 'destroy'])->name('master.role.destroy');
            Route::post('/role/{id}/storerolepermission', [RoleController::class, 'storeRolePermission'])->name('master.role.storerolepermission');
            Route::post('/role/{id}/storegrouprolepermission', [RoleController::class, 'storeGroupRolePermission'])->name('master.role.storegrouprolepermission');

            Route::post('/app', [AppController::class, 'store'])->name('master.app.store');
            Route::put('/app/{app}', [AppController::class, 'update'])->name('master.app.update');
            Route::delete('/app/{app}', [AppController::class, 'destroy'])->name('master.app.destroy');

            Route::post('/permission', [PermissionController::class, 'store'])->name('master.permission.store');
            Route::put('/permission/{permission}', [PermissionController::class, 'update'])->name('master.permission.update');
            Route::delete('/permission/{permission}', [PermissionController::class, 'destroy'])->name('master.permission.destroy');

            Route::post('/module', [ModuleController::class, 'store'])->name('master.module.store');
            Route::put('/module/{module}', [ModuleController::class, 'update'])->name('master.module.update');
            Route::delete('/module/{module}', [ModuleController::class, 'destroy'])->name('master.module.destroy');

            Route::post('/users', [UsersController::class, 'store'])->name('master.users.store');
            Route::put('/users/{user}', [UsersController::class, 'update'])->name('master.users.update');
            Route::delete('/users/{user}', [UsersController::class, 'destroy'])->name('master.users.destroy');

            // Project RBAC (Workspace)
            Route::post('/project-role', [ProjectRoleController::class, 'store'])->name('master.project-role.store');
            Route::put('/project-role/{id}', [ProjectRoleController::class, 'update'])->name('master.project-role.update');
            Route::delete('/project-role/{id}', [ProjectRoleController::class, 'destroy'])->name('master.project-role.destroy');
            Route::post('/project-role/{id}/createrolepermission', [ProjectRoleController::class, 'syncPermissions'])->name('master.project-role.sync-permission');

            Route::post('/project-module', [ProjectModuleController::class, 'store'])->name('master.project-module.store');
            Route::put('/project-module/{id}', [ProjectModuleController::class, 'update'])->name('master.project-module.update');
            Route::delete('/project-module/{id}', [ProjectModuleController::class, 'destroy'])->name('master.project-module.destroy');

            Route::post('/project-permission', [ProjectPermissionController::class, 'store'])->name('master.project-permission.store');
            Route::put('/project-permission/{id}', [ProjectPermissionController::class, 'update'])->name('master.project-permission.update');
            Route::delete('/project-permission/{id}', [ProjectPermissionController::class, 'destroy'])->name('master.project-permission.destroy');

            // SLA Tier
            Route::post('/sla-tier', [SlaTierController::class, 'store'])->name('master.sla-tier.store');
            Route::put('/sla-tier/{id}', [SlaTierController::class, 'update'])->name('master.sla-tier.update');
            Route::delete('/sla-tier/{id}', [SlaTierController::class, 'destroy'])->name('master.sla-tier.destroy');

            // Master HR & Organisasi
            Route::post('/cabang', [CabangController::class, 'store'])->name('master.cabang.store');
            Route::put('/cabang/{kode_cabang}', [CabangController::class, 'update'])->name('master.cabang.update');
            Route::delete('/cabang/{kode_cabang}', [CabangController::class, 'destroy'])->name('master.cabang.destroy');

            Route::post('/departemen', [DepartemenController::class, 'store'])->name('master.departemen.store');
            Route::put('/departemen/{kode_dept}', [DepartemenController::class, 'update'])->name('master.departemen.update');
            Route::delete('/departemen/{kode_dept}', [DepartemenController::class, 'destroy'])->name('master.departemen.destroy');

            Route::post('/jabatan', [JabatanController::class, 'store'])->name('master.jabatan.store');
            Route::put('/jabatan/{kode_jabatan}', [JabatanController::class, 'update'])->name('master.jabatan.update');
            Route::delete('/jabatan/{kode_jabatan}', [JabatanController::class, 'destroy'])->name('master.jabatan.destroy');

            Route::post('/karyawan', [KaryawanController::class, 'store'])->name('master.karyawan.store');
            Route::put('/karyawan/{nik}', [KaryawanController::class, 'update'])->name('master.karyawan.update');
            Route::delete('/karyawan/{nik}', [KaryawanController::class, 'destroy'])->name('master.karyawan.destroy');
            Route::post('/karyawan/{nik}/link-user', [KaryawanController::class, 'linkUser'])->name('master.karyawan.link-user');
            Route::delete('/karyawan/{nik}/unlink-user', [KaryawanController::class, 'unlinkUser'])->name('master.karyawan.unlink-user');
            Route::put('/karyawan/{nik}/cabang', [KaryawanController::class, 'syncCabang'])->name('master.karyawan.sync-cabang');

            Route::post('/status-karyawan', [StatusKaryawanController::class, 'store'])->name('master.status-karyawan.store');
            Route::put('/status-karyawan/{kode_status_karyawan}', [StatusKaryawanController::class, 'update'])->name('master.status-karyawan.update');
            Route::delete('/status-karyawan/{kode_status_karyawan}', [StatusKaryawanController::class, 'destroy'])->name('master.status-karyawan.destroy');

            Route::post('/branch-region', [BranchRegionController::class, 'store'])->name('master.branch-region.store');
            Route::put('/branch-region/{territory_code}', [BranchRegionController::class, 'update'])->name('master.branch-region.update');
            Route::delete('/branch-region/{territory_code}', [BranchRegionController::class, 'destroy'])->name('master.branch-region.destroy');

            Route::post('/status-kawin', [StatusKawinController::class, 'store'])->name('master.status-kawin.store');
            Route::put('/status-kawin/{kode_status_kawin}', [StatusKawinController::class, 'update'])->name('master.status-kawin.update');
            Route::delete('/status-kawin/{kode_status_kawin}', [StatusKawinController::class, 'destroy'])->name('master.status-kawin.destroy');

            // Master Cardstock
            Route::prefix('cardstock')->group(function () {
                Route::post('/items', [CardstockItemsController::class, 'store'])->name('cardstock.items.store');
                Route::put('/items/{id}', [CardstockItemsController::class, 'update'])->name('cardstock.items.update');
                Route::delete('/items/{id}', [CardstockItemsController::class, 'destroy'])->name('cardstock.items.destroy');

                Route::post('/categories', [CardstockCategoriesController::class, 'store'])->name('cardstock.categories.store');
                Route::put('/categories/{id}', [CardstockCategoriesController::class, 'update'])->name('cardstock.categories.update');
                Route::delete('/categories/{id}', [CardstockCategoriesController::class, 'destroy'])->name('cardstock.categories.destroy');

                Route::post('/opening-balances', [CardstockOpeningBalanceController::class, 'store'])->name('cardstock.opening-balances.store');
                Route::post('/opening-balances/roll-forward', [CardstockOpeningBalanceController::class, 'rollForward'])->name('cardstock.opening-balances.roll-forward');
                Route::delete('/opening-balances/{id}', [CardstockOpeningBalanceController::class, 'destroy'])->name('cardstock.opening-balances.destroy');
            });
        });
    });

    // =========================================================================
    // APP GROUP 4: CARDSTOCK (/cardstock/*)
    // =========================================================================
    Route::prefix('cardstock')->group(function () {
        // [ENTRY POINT] App Launcher khusus Cardstock (OR-logic via AppLandingResolver)
        Route::get('/', [AppLauncherController::class, 'appEntry'])
            ->defaults('appKey', 'cardstock')
            ->name('cardstock.entry');

        // ---------------------------------------------------------------------
        // SECTION FE (View Halaman, Partial Async, Lookup & Export)
        // ---------------------------------------------------------------------
        Route::get('/scanner', [CardstockScannerController::class, 'index'])->can('cardstock.scanner.view')->name('cardstock.scanner');
        Route::get('/scanner/operator-logs', [CardstockScannerController::class, 'operatorLogs'])->can('cardstock.scanner.view')->name('cardstock.scanner.operator-logs');

        Route::get('/dashboard', [CardstockDashboardController::class, 'index'])->can('cardstock.dashboard.view')->name('cardstock.dashboard');
        Route::get('/dashboard/async', [CardstockDashboardController::class, 'indexAsync'])->can('cardstock.dashboard.view')->name('cardstock.dashboard.async');
        Route::get('/dashboard/export', [CardstockDashboardController::class, 'export'])->can('cardstock.dashboard.export')->name('cardstock.dashboard.export');

        Route::get('/scans', [CardstockScansController::class, 'index'])->can('cardstock.scans.view')->name('cardstock.scans');
        Route::get('/scans/async', [CardstockScansController::class, 'indexAsync'])->can('cardstock.scans.view')->name('cardstock.scans.async');

        Route::get('/mutations', [CardstockMutationsController::class, 'index'])->can('cardstock.mutations.view')->name('cardstock.mutations');
        Route::get('/mutations/async', [CardstockMutationsController::class, 'indexAsync'])->can('cardstock.mutations.view')->name('cardstock.mutations.async');

        // Lookup cepat SKU & Barcode untuk Scanner dan Saldo Awal
        Route::get('/items/quick-lookup', [CardstockItemsController::class, 'quickLookup'])->name('cardstock.items.quick-lookup');
        Route::get('/items/by-barcode', [CardstockItemsController::class, 'lookupByBarcode'])->name('cardstock.items.by-barcode');

        // ---------------------------------------------------------------------
        // SECTION BE (Service Mutasi Data api-data)
        // ---------------------------------------------------------------------
        Route::prefix('api-data')->group(function () {
            Route::post('/counting/quick-commit', [CardstockScannerController::class, 'quickCommit'])->name('cardstock.counting.quick-commit');
            Route::put('/scans/items/{detailId}', [CardstockScansController::class, 'updateItem'])->name('cardstock.scans.items.update');
            Route::delete('/scans/items/{detailId}', [CardstockScansController::class, 'destroyItem'])->name('cardstock.scans.items.destroy');
        });
    });

    // =========================================================================
    // APP GROUP 5: SETTING (/setting/*)
    // =========================================================================
    Route::prefix('setting')->group(function () {
        // [ENTRY POINT] App Launcher khusus Setting (OR-logic via AppLandingResolver)
        Route::get('/', [AppLauncherController::class, 'appEntry'])
            ->defaults('appKey', 'setting')
            ->name('setting.entry');

        // ---------------------------------------------------------------------
        // SECTION FE (View Halaman & Partial Async)
        // ---------------------------------------------------------------------
        Route::get('/account', [AccountController::class, 'index'])->can('setting.account.view')->name('setting.account');
        Route::get('/account/async', [AccountController::class, 'indexAsync'])->can('setting.account.view')->name('setting.account.async');

        Route::get('/account-security', [AccountSecurityController::class, 'index'])->can('setting.account-security.view')->name('setting.account-security');
        Route::get('/account-security/async', [AccountSecurityController::class, 'indexAsync'])->can('setting.account-security.view')->name('setting.account-security.async');

        Route::get('/ui-templating', [UiTemplatingController::class, 'index'])->can('setting.ui-templating.view')->name('setting.ui-templating');
        Route::get('/ui-templating/async', [UiTemplatingController::class, 'indexAsync'])->can('setting.ui-templating.view')->name('setting.ui-templating.async');

        // ---------------------------------------------------------------------
        // SECTION BE (Service Mutasi Data api-data)
        // ---------------------------------------------------------------------
        Route::prefix('api-data')->group(function () {
            Route::post('/ui-templating', [UiTemplatingController::class, 'save'])->name('setting.ui-templating.save');
            Route::post('/ui-templating/reset', [UiTemplatingController::class, 'reset'])->name('setting.ui-templating.reset');

            Route::put('/account', [AccountController::class, 'update'])->name('setting.account.update');
            Route::post('/account/avatar', [AccountController::class, 'uploadAvatar'])->name('setting.account.avatar.upload');
            Route::delete('/account/avatar', [AccountController::class, 'removeAvatar'])->name('setting.account.avatar.remove');
            Route::put('/account-security/password', [AccountSecurityController::class, 'updatePassword'])->name('setting.account-security.password');
        });
    });
});

require __DIR__ . '/auth.php';
