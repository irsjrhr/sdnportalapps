<?php

declare(strict_types=1);

namespace App\Services\MasterServices\BusinessClass;

use App\Models\Rbac\User;
use App\Models\Workspace\WorkspaceProject;
use App\Models\Workspace\WorkspaceProjectModule;
use App\Models\Workspace\WorkspaceProjectRole;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use App\Services\WorkspaceServices\ProjectAuthorizationService;
use Illuminate\Support\Facades\DB;

class ProjectActiveAuthorizationService extends BaseBusinessService
{
    /**
     * Mengambil opsi filter proyek, project role, dan project module untuk halaman Project Auth Matrix.
     */
    public function get_filters(): array
    {
        if (! ProjectAuthorizationService::hasProjectAuthTables()) {
            return ResponseContract::success_ok('Filter dimuat.', [
                'projects' => collect(),
                'roles' => collect(),
                'modules' => collect(),
            ]);
        }

        return ResponseContract::success_ok('Filter Project Auth Matrix dimuat.', [
            'projects' => WorkspaceProject::orderBy('code')->get(['id', 'code', 'title']),
            'roles' => WorkspaceProjectRole::where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'modules' => WorkspaceProjectModule::where('is_active', true)->orderBy('sort_order')->get(['id', 'name', 'slug']),
        ]);
    }

    /**
     * Mengambil KPI, dataset grafik Chart.js, dan tabel matriks aktif Project RBAC.
     */
    public function get_data(): array
    {
        if (! ProjectAuthorizationService::hasProjectAuthTables() || ! ProjectAuthorizationService::hasModelHasRoleTable()) {
            return ResponseContract::bad_request('Tabel otorisasi proyek (workspace_project_model_has_role / permissions) belum tersedia.');
        }

        $search = trim((string) $this->getPayloadValue('search', ''));
        $projectId = (int) $this->getPayloadValue('project_id', 0);
        $roleId = (int) $this->getPayloadValue('project_role_id', 0);
        $moduleId = (int) $this->getPayloadValue('project_module_id', 0);
        $perPage = (int) $this->getPayloadValue('per_page', 15);
        if (! in_array($perPage, [10, 15, 25, 50], true)) {
            $perPage = 15;
        }

        $conn = DB::connection('db_workspace');

        // Jika ada pencarian teks, pre-resolve ID user yang cocok di koneksi db_core (cross-DB safe)
        $matchedUserIds = [];
        if ($search !== '') {
            $matchedUserIds = User::query()
                ->where(function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
                ->pluck('id')
                ->all();
        }

        $baseQuery = $conn->table('workspace_project_model_has_role as pmhr')
            ->join('workspace_projects as p', 'p.id', '=', 'pmhr.project_id')
            ->join('workspace_project_roles as r', 'r.id', '=', 'pmhr.project_role_id')
            ->join('workspace_project_role_has_permission as rhp', 'rhp.project_role_id', '=', 'r.id')
            ->join('workspace_project_permissions as perm', 'perm.id', '=', 'rhp.project_permission_id')
            ->join('workspace_project_module as m', 'm.id', '=', 'perm.project_module_id')
            ->where('pmhr.model_type', User::class)
            ->where('r.is_active', 1)
            ->where('m.is_active', 1)
            ->when($projectId > 0, fn ($q) => $q->where('p.id', $projectId))
            ->when($roleId > 0, fn ($q) => $q->where('r.id', $roleId))
            ->when($moduleId > 0, fn ($q) => $q->where('m.id', $moduleId))
            ->when($search !== '', function ($q) use ($search, $matchedUserIds) {
                $q->where(function ($sub) use ($search, $matchedUserIds) {
                    $sub->where('p.title', 'like', "%{$search}%")
                        ->orWhere('p.code', 'like', "%{$search}%")
                        ->orWhere('r.name', 'like', "%{$search}%")
                        ->orWhere('perm.slug', 'like', "%{$search}%");
                    if (! empty($matchedUserIds)) {
                        $sub->orWhereIn('pmhr.model_id', $matchedUserIds);
                    }
                });
            });

        $summary = [
            'active_projects' => (clone $baseQuery)->distinct()->count('p.id'),
            'active_roles' => (clone $baseQuery)->distinct()->count('r.id'),
            'active_permissions' => (clone $baseQuery)->distinct()->count('perm.id'),
        ];

        $byProject = (clone $baseQuery)
            ->selectRaw('p.code as label, COUNT(DISTINCT pmhr.model_id) as total_users')
            ->groupBy('p.code')
            ->orderByDesc('total_users')
            ->limit(8)
            ->get();

        $byRole = (clone $baseQuery)
            ->selectRaw('r.name as label, COUNT(DISTINCT pmhr.id) as total_assignments')
            ->groupBy('r.name')
            ->orderByDesc('total_assignments')
            ->limit(8)
            ->get();

        $byModule = (clone $baseQuery)
            ->selectRaw('m.name as label, COUNT(DISTINCT perm.id) as total_permissions')
            ->groupBy('m.name')
            ->orderByDesc('total_permissions')
            ->limit(11)
            ->get();

        $rows = (clone $baseQuery)
            ->select([
                'p.code as project_code',
                'p.title as project_title',
                'pmhr.model_id as user_id',
                'r.name as role_name',
                'r.badge_class as role_badge',
                'm.name as module_name',
                'perm.slug as permission_slug',
                'perm.name as permission_name',
            ])
            ->orderBy('p.code')
            ->orderBy('pmhr.model_id')
            ->orderBy('m.name')
            ->orderBy('perm.slug')
            ->paginate($perPage)
            ->withQueryString();

        // Hydrate user_name & user_email dari koneksi db_core (cross-DB safe)
        $pageUserIds = collect($rows->items())->pluck('user_id')->filter()->unique()->values()->all();
        $usersMap = ! empty($pageUserIds)
            ? User::whereIn('id', $pageUserIds)->get(['id', 'name', 'email'])->keyBy('id')
            : collect();

        $rows->getCollection()->transform(function ($row) use ($usersMap) {
            $u = $usersMap->get($row->user_id);
            $row->user_name = $u?->name ?? ('User #' . $row->user_id);
            $row->user_email = $u?->email ?? '-';

            return $row;
        });

        return ResponseContract::success_ok('Matriks otorisasi proyek dimuat.', [
            'summary' => $summary,
            'charts' => [
                'byProject' => $byProject,
                'byRole' => $byRole,
                'byModule' => $byModule,
            ],
            'rows' => $rows,
        ]);
    }
}
