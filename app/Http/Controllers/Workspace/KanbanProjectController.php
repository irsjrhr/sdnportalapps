<?php

namespace App\Http\Controllers\Workspace;

use App\Exports\Workspace\KanbanProjectsListXlsxExport;
use App\Http\Controllers\Controller;
use App\Models\Workspace\WorkspaceProject;
use App\Services\WorkspaceServices\FaceCade\ProjectFacade;
use App\Services\WorkspaceServices\ProjectAuthorizationService;
use App\Services\WorkspaceServices\FaceCade\WorkspaceDashboardFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KanbanProjectController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial HTML Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman utama papan Kanban proyek beserta daftar user untuk lead project.
     * @route GET /workspace/kanban-project (workspace.kanban-project)
     */
    public function index(): View
    {
        $res = ProjectFacade::execute('get_filters', recordLog: false);
        $users = $res['data']['users'] ?? collect();

        return view('workspace.kanban-project.index', compact('users'));
    }

    /**
     * Mengekspor daftar proyek (terfilter) pada Kanban Project ke Excel (.xlsx) 2 sheet:
     * Projects Portfolio & Governance + Summary & Docs Links.
     * @route GET /workspace/kanban-project/export (workspace.kanban-project.export)
     */
    public function export(Request $request): BinaryFileResponse|RedirectResponse
    {
        $res = ProjectFacade::execute(
            'export_data',
            $request->only(['search', 'status', 'priority']),
            recordLog: false
        );

        if (! ($res['success'] ?? false)) {
            return redirect()
                ->route('workspace.kanban-project')
                ->with('error', $res['message'] ?? 'Gagal mengekspor daftar proyek.');
        }

        $projects = $res['data']['projects'] ?? collect();
        $xlsxPath = KanbanProjectsListXlsxExport::generate($projects, [
            'generated_at' => now()->format('d M Y H:i:s'),
            'search' => (string) ($res['data']['search'] ?? ''),
            'status' => (string) ($res['data']['status'] ?? ''),
            'priority' => (string) ($res['data']['priority'] ?? ''),
        ]);

        $filename = 'kanban_projects_portfolio_' . now()->format('Ymd_His') . '.xlsx';

        return response()->download($xlsxPath, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Memuat partial HTML papan Kanban Board proyek secara asynchronous dengan filter pencarian, status, dan prioritas.
     * @route GET /workspace/kanban-project/kanban-board-async (workspace.kanban-project.kanban-board.async)
     */
    public function kanbanBoardAsync(Request $request): View
    {
        $res = ProjectFacade::execute('get_data', $request->only(['search', 'status', 'priority']), recordLog: false);

        return view('workspace.kanban-project.kanban_board_async', [
            'projects' => $res['data']['projects'] ?? collect(),
            'grouped' => $res['data']['grouped'] ?? [],
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat data proyek.'),
        ]);
    }

    /**
     * Memuat partial HTML Portofolio Dashboard pada Kanban Project secara asynchronous.
     * @route GET /workspace/kanban-project/dashboard-async (workspace.kanban-project.dashboard.async)
     */
    public function dashboardAsync(Request $request): View
    {
        $res = WorkspaceDashboardFacade::execute('get_data', $request->only(['project_id']), recordLog: false);
        $data = $res['data'] ?? [];

        return view('workspace.kanban-project.dashboard_async', [
            'projects' => $data['projects'] ?? collect(),
            'kpis' => $data['kpis'] ?? [
                'totalProjects' => 0,
                'totalTasks' => 0,
                'completedTasks' => 0,
                'urgentTasks' => 0,
                'avgProgress' => 0,
            ],
            'charts' => $data['charts'] ?? [
                'tasksByStatus' => ['labels' => [], 'counts' => []],
                'tasksByPriority' => ['labels' => [], 'counts' => []],
                'projectProgress' => ['labels' => [], 'progress' => []],
            ],
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat portofolio dashboard proyek.'),
        ]);
    }

    /**
     * Memuat partial HTML tab Board & List View pada Kanban Project secara asynchronous.
     * @route GET /workspace/kanban-project/board-list-async (workspace.kanban-project.board-list.async)
     */
    public function boardListAsync(): View
    {
        return view('workspace.kanban-project.board_list_async');
    }

    /**
     * Memuat partial HTML tab Calendar & Timeline pada Kanban Project secara asynchronous.
     * @route GET /workspace/kanban-project/timeline-async (workspace.kanban-project.timeline.async)
     */
    public function timelineAsync(): View
    {
        return view('workspace.kanban-project.timeline_async');
    }

    /**
     * Memuat partial HTML shell tab Role & Permission Project pada Kanban Project secara asynchronous.
     * @route GET /workspace/kanban-project/role-permissions-async (workspace.kanban-project.role-permissions.async)
     */
    public function rolePermissionsHubAsync(): View
    {
        return view('workspace.kanban-project.role_permissions_hub_async');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Mutasi Data via 3-Tier Services Pipeline)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Memvalidasi input dan menyimpan proyek baru melalui ProjectFacade.
     * @route POST /workspace/api-data/kanban-project (workspace.kanban-project.store)
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'nullable|string|max:50|unique:db_workspace.workspace_projects,code',
            'title' => 'required|string|max:150',
            'domain' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:todo,in-progress,review,completed',
            'priority' => 'required|in:Urgent,High,Medium,Normal',
            'lead_user_id' => 'nullable|integer|exists:db_core.users,id',
            'affected_team' => 'nullable|string|max:255',
            'pic_user' => 'nullable|string|max:150',
            'workaround' => 'nullable|string',
            'action_plan' => 'nullable|string',
            'historical_data' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        $res = ProjectFacade::execute('store', $validated);

        return $this->crudResponse($request, $res, 'workspace.kanban-project', 'Gagal menambah proyek.');
    }

    /**
     * Memvalidasi input dan memperbarui data proyek melalui ProjectFacade.
     * @route PUT /workspace/api-data/kanban-project/{project} (workspace.kanban-project.update)
     */
    public function update(Request $request, WorkspaceProject $project): RedirectResponse|JsonResponse
    {
        $projAuth = app(ProjectAuthorizationService::class);
        if (! $projAuth->canPermissionInProject($request->user(), (int) $project->id, 'setting.manage')) {
            $msg = "[Autorisasi Project] Anda tidak memiliki hak akses 'setting.manage' pada proyek ini.";
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 403);
            }

            return redirect()->back()->with('error', $msg);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'domain' => 'nullable|string|max:150',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:100',
            'status' => 'required|in:todo,in-progress,review,completed',
            'priority' => 'required|in:Urgent,High,Medium,Normal',
            'progress' => 'nullable|integer|min:0|max:100',
            'lead_user_id' => 'nullable|integer|exists:db_core.users,id',
            'affected_team' => 'nullable|string|max:255',
            'pic_user' => 'nullable|string|max:150',
            'workaround' => 'nullable|string',
            'action_plan' => 'nullable|string',
            'historical_data' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
        ]);

        $validated['project_id'] = $project->id;
        $res = ProjectFacade::execute('update', $validated);

        return $this->crudResponse($request, $res, 'workspace.kanban-project', 'Gagal memperbarui proyek.');
    }

    /**
     * Memperbarui status kolom Kanban proyek melalui ProjectFacade.
     * @route PATCH /workspace/api-data/kanban-project/{project}/status (workspace.kanban-project.status)
     */
    public function updateStatus(Request $request, WorkspaceProject $project): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:todo,in-progress,review,completed',
        ]);

        $res = ProjectFacade::execute('updateStatus', [
            'project_id' => $project->id,
            'status' => $validated['status'],
        ]);

        return $this->crudResponse($request, $res, 'workspace.kanban-project', 'Gagal mengubah status proyek.');
    }

    /**
     * Mengambil ringkasan dampak relasi sebelum proyek dihapus (untuk modal konfirmasi).
     * @route GET /workspace/kanban-project/{project}/delete-impact (workspace.kanban-project.delete-impact)
     */
    public function deleteImpact(WorkspaceProject $project): JsonResponse
    {
        $res = ProjectFacade::execute('get_delete_impact', ['project_id' => $project->id], recordLog: false);

        return response()->json([
            'success' => (bool) ($res['success'] ?? false),
            'message' => $res['message'] ?? '',
            'data' => $res['data'] ?? [],
        ], ($res['success'] ?? false) ? 200 : 404);
    }

    /**
     * Menghapus proyek yang dipilih melalui ProjectFacade.
     * @route DELETE /workspace/api-data/kanban-project/{project} (workspace.kanban-project.destroy)
     */
    public function destroy(Request $request, WorkspaceProject $project): RedirectResponse|JsonResponse
    {
        $res = ProjectFacade::execute('destroy', ['project_id' => $project->id]);

        return $this->crudResponse($request, $res, 'workspace.kanban-project', 'Gagal menghapus proyek.');
    }
}
