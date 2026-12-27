@extends('layouts.app')

@php
    $pageTitle = 'Master Dashboard - Syncboard';
    $currentPage = 'dashboard';
    $currentModule = 'master';
@endphp

@push('styles')
<style>
    #masterDashboardScopeTabs {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        padding: 0.375rem;
    }
    #masterDashboardScopeTabs .nav-link {
        color: #64748b;
        background-color: transparent;
        border: 1px solid transparent;
        border-radius: 0.625rem;
        transition: all 0.18s ease;
    }
    #masterDashboardScopeTabs .nav-link:hover:not(.active) {
        color: #0f172a;
        background-color: rgba(255, 255, 255, 0.65);
    }
    #masterDashboardScopeTabs .nav-link.active {
        color: #0f172a;
        background-color: #ffffff;
        border-color: #e2e8f0;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
    }
</style>
@endpush

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-dark">
            <i class="fa-solid fa-chart-pie fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Administration</h1>
            <span class="text-muted fs-7">Analitik &amp; visualisasi master data App, Module, dan RBAC (db_sdnportalapps)</span>
        </div>
    </div>

    <form id="filterForm" class="d-flex flex-wrap align-items-center gap-2">
        <select class="form-select fs-7" id="filterApp" style="width: 190px;">
            <option value="">Semua App</option>
            @foreach ($apps as $app)
                <option value="{{ $app->id }}">{{ $app->name }}</option>
            @endforeach
        </select>
        <select class="form-select fs-7" id="filterRole" style="width: 190px;">
            <option value="">Semua Role</option>
            @foreach ($roles as $r)
                <option value="{{ $r->name }}">{{ $r->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary fs-7 fw-semibold" title="Terapkan Filter Grafik">
            <i class="fa-solid fa-filter me-1"></i> Filter
        </button>
        <button type="button" class="btn btn-light border fs-7" id="btnResetFilter" title="Reset Filter">
            <i class="fa-solid fa-rotate-left"></i>
        </button>
    </form>
</section>

<div class="view-wrapper flex-grow-1 p-4" id="asyncContainer">
    <div class="text-center py-5 text-muted">
        <div class="spinner-border text-primary mb-2" role="status"></div>
        <div class="fs-7">Memuat grafik master data...</div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
$(document).ready(function () {
    const chartInstances = {};

    function destroyCharts() {
        Object.keys(chartInstances).forEach(function (key) {
            if (chartInstances[key]) {
                chartInstances[key].destroy();
                delete chartInstances[key];
            }
        });
    }

    function buildPalette(count) {
        const base = [
            '#4f46e5', '#0ea5e9', '#10b981', '#f59e0b',
            '#ef4444', '#8b5cf6', '#ec4899', '#14b8a6',
            '#6366f1', '#f97316'
        ];
        const colors = [];
        for (let i = 0; i < count; i++) {
            colors.push(base[i % base.length]);
        }
        return colors;
    }

    function renderMasterDashboardCharts() {
        const dataEl = document.getElementById('masterDashboardChartData');
        if (!dataEl || typeof Chart === 'undefined') {
            return;
        }

        let payload = {};
        try {
            payload = JSON.parse(dataEl.textContent || '{}');
        } catch (e) {
            return;
        }

        destroyCharts();

        // 1. Grafik Distribusi User per Role (Bar)
        const usersRoleCtx = document.getElementById('chartUsersPerRole');
        if (usersRoleCtx && payload.usersPerRole) {
            chartInstances.usersPerRole = new Chart(usersRoleCtx, {
                type: 'bar',
                data: {
                    labels: payload.usersPerRole.labels || [],
                    datasets: [{
                        label: 'Jumlah User',
                        data: payload.usersPerRole.counts || [],
                        backgroundColor: 'rgba(79, 70, 229, 0.85)',
                        borderColor: '#4f46e5',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 2. Grafik Komposisi Tipe Akun (Doughnut)
        const compCtx = document.getElementById('chartUserComposition');
        if (compCtx && payload.userComposition) {
            chartInstances.userComposition = new Chart(compCtx, {
                type: 'doughnut',
                data: {
                    labels: payload.userComposition.labels || [],
                    datasets: [{
                        data: payload.userComposition.counts || [],
                        backgroundColor: ['#4f46e5', '#0ea5e9'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 14, font: { size: 12 } }
                        }
                    }
                }
            });
        }

        // 3. Grafik Distribusi Module per App (Horizontal Bar)
        const modAppCtx = document.getElementById('chartModulesPerApp');
        if (modAppCtx && payload.modulesPerApp) {
            const labels = payload.modulesPerApp.labels || [];
            chartInstances.modulesPerApp = new Chart(modAppCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Module',
                        data: payload.modulesPerApp.counts || [],
                        backgroundColor: buildPalette(labels.length),
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 4. Grafik Distribusi Permission per Module (Horizontal Bar)
        const permModuleCtx = document.getElementById('chartPermissionsPerModule');
        if (permModuleCtx && payload.permissionsPerModule) {
            const labels = payload.permissionsPerModule.labels || [];
            chartInstances.permissionsPerModule = new Chart(permModuleCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Permission',
                        data: payload.permissionsPerModule.counts || [],
                        backgroundColor: buildPalette(labels.length),
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 5. Grafik Cakupan Permission per Role (Bar)
        const permRoleCtx = document.getElementById('chartPermissionsPerRole');
        if (permRoleCtx && payload.permissionsPerRole) {
            chartInstances.permissionsPerRole = new Chart(permRoleCtx, {
                type: 'bar',
                data: {
                    labels: payload.permissionsPerRole.labels || [],
                    datasets: [{
                        label: 'Total Permission',
                        data: payload.permissionsPerRole.counts || [],
                        backgroundColor: 'rgba(16, 185, 129, 0.85)',
                        borderColor: '#10b981',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 6. HR: Karyawan per Cabang Utama (Bar)
        const karCabangCtx = document.getElementById('chartKaryawanPerCabang');
        if (karCabangCtx && payload.karyawanPerCabang) {
            chartInstances.karyawanPerCabang = new Chart(karCabangCtx, {
                type: 'bar',
                data: {
                    labels: payload.karyawanPerCabang.labels || [],
                    datasets: [{
                        label: 'Jumlah Karyawan',
                        data: payload.karyawanPerCabang.counts || [],
                        backgroundColor: 'rgba(14, 165, 233, 0.85)',
                        borderColor: '#0ea5e9',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 7. HR: Relasi Akun User (Doughnut)
        const karLinkCtx = document.getElementById('chartKaryawanAccountLink');
        if (karLinkCtx && payload.karyawanAccountLink) {
            chartInstances.karyawanAccountLink = new Chart(karLinkCtx, {
                type: 'doughnut',
                data: {
                    labels: payload.karyawanAccountLink.labels || [],
                    datasets: [{
                        data: payload.karyawanAccountLink.counts || [],
                        backgroundColor: ['#10b981', '#e2e8f0'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 14, font: { size: 12 } }
                        }
                    }
                }
            });
        }

        // 8. HR: Karyawan per Departemen (Horizontal Bar)
        const karDeptCtx = document.getElementById('chartKaryawanPerDept');
        if (karDeptCtx && payload.karyawanPerDept) {
            const labels = payload.karyawanPerDept.labels || [];
            chartInstances.karyawanPerDept = new Chart(karDeptCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Karyawan',
                        data: payload.karyawanPerDept.counts || [],
                        backgroundColor: buildPalette(labels.length),
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 9. HR: Karyawan per Jabatan (Horizontal Bar)
        const karJabCtx = document.getElementById('chartKaryawanPerJabatan');
        if (karJabCtx && payload.karyawanPerJabatan) {
            const labels = payload.karyawanPerJabatan.labels || [];
            chartInstances.karyawanPerJabatan = new Chart(karJabCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Karyawan',
                        data: payload.karyawanPerJabatan.counts || [],
                        backgroundColor: buildPalette(labels.length),
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 10. Workspace: Project Permission per Module (Horizontal Bar)
        const projModCtx = document.getElementById('chartProjectPermissionsPerModule');
        if (projModCtx && payload.projectPermissionsPerModule) {
            const labels = payload.projectPermissionsPerModule.labels || [];
            chartInstances.projectPermissionsPerModule = new Chart(projModCtx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Permission',
                        data: payload.projectPermissionsPerModule.counts || [],
                        backgroundColor: buildPalette(labels.length),
                        borderRadius: 6,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 11. Workspace: Project Permission per Role (Bar)
        const projRoleCtx = document.getElementById('chartProjectPermissionsPerRole');
        if (projRoleCtx && payload.projectPermissionsPerRole) {
            chartInstances.projectPermissionsPerRole = new Chart(projRoleCtx, {
                type: 'bar',
                data: {
                    labels: payload.projectPermissionsPerRole.labels || [],
                    datasets: [{
                        label: 'Total Permission',
                        data: payload.projectPermissionsPerRole.counts || [],
                        backgroundColor: 'rgba(139, 92, 246, 0.85)',
                        borderColor: '#8b5cf6',
                        borderWidth: 1,
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }
    }

    const DASHBOARD_TAB_KEY = 'sdn_master_dashboard_active_tab';

    function restoreMasterDashboardTab() {
        const savedTarget = localStorage.getItem(DASHBOARD_TAB_KEY);
        if (!savedTarget) return;
        const btn = document.querySelector(`#masterDashboardScopeTabs button[data-bs-target="${savedTarget}"]`);
        if (btn && typeof bootstrap !== 'undefined') {
            bootstrap.Tab.getOrCreateInstance(btn).show();
        }
    }

    $(document).on('shown.bs.tab', '#masterDashboardScopeTabs button[data-bs-toggle="pill"]', function (e) {
        const target = $(e.target).data('bsTarget');
        if (target) {
            localStorage.setItem(DASHBOARD_TAB_KEY, target);
        }
        Object.keys(chartInstances).forEach(function (key) {
            if (chartInstances[key]) {
                chartInstances[key].resize();
            }
        });
    });

    function loadDashboardAsync() {
        AppApi.loadHtml("{{ route('master.dashboard.async') }}", {
            app_id: $('#filterApp').val() || '',
            role: $('#filterRole').val() || ''
        }, '#asyncContainer', {
            errorMessage: 'Gagal memuat data dashboard secara asynchronous.',
            onSuccess: function () {
                renderMasterDashboardCharts();
                restoreMasterDashboardTab();
            }
        });
    }

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        loadDashboardAsync();
    });

    $('#btnResetFilter').on('click', function () {
        $('#filterApp').val('');
        $('#filterRole').val('');
        loadDashboardAsync();
    });

    loadDashboardAsync();
});
</script>
@endpush
@endsection
