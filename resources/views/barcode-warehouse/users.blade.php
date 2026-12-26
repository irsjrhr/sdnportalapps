@extends('layouts.app', [
    'currentModule' => 'master',
    'currentPage' => 'barcode-users',
    'pageTitleClean' => 'Users & Role Access',
])

@section('title', 'Users & Role Access — Barcode Warehouse')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/warehouse.css') }}">
@endpush

@php
    $initialUsers = [
        ['id' => 1, 'name' => 'Irshandy Hardadi', 'email' => 'irshandy.hardadi@sdn.id', 'role' => 'Admin',    'is_deleted' => false],
        ['id' => 2, 'name' => 'Budi Santoso',     'email' => 'budi.santoso@sdn.id',     'role' => 'Operator', 'is_deleted' => false],
        ['id' => 3, 'name' => 'Rina Wijaya',      'email' => 'rina.wijaya@sdn.id',      'role' => 'Operator', 'is_deleted' => false],
        ['id' => 4, 'name' => 'Siti Aminah',      'email' => 'siti.aminah@sdn.id',      'role' => 'Operator', 'is_deleted' => true],
    ];
@endphp

@section('content')
<section class="project-header p-4 bg-white border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="rounded-3 d-flex align-items-center justify-content-center text-white bg-primary shadow-xs" style="width: 48px; height: 48px;">
            <i class="fa-solid fa-users-gear fs-4"></i>
        </div>
        <div>
            <div class="d-flex align-items-center gap-2">
                <h1 class="project-title h4 fw-extrabold mb-0 text-dark">Manajemen Users & Hak Akses</h1>
                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fs-9">UI STATIS</span>
            </div>
            <span class="text-muted fs-7">Kelola akun Admin Gudang dan Operator Scanner</span>
        </div>
    </div>
    <button class="btn btn-primary px-3 py-2 fw-semibold rounded-3" data-bs-toggle="modal" data-bs-target="#addWarehouseUserModal">
        <i class="fa-solid fa-user-plus me-1"></i> Tambah User
    </button>
</section>

<div class="view-wrapper flex-grow-1 p-4 bg-main">
    <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 fs-7">
                <thead class="table-light fs-8 text-uppercase text-muted">
                    <tr>
                        <th class="ps-4">Nama User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Deleted</th>
                        <th class="pe-4 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody id="warehouseUsersTableBody"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addWarehouseUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form onsubmit="handleAddWarehouseUser(event)" class="modal-content rounded-4">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <label class="form-label fs-8 fw-bold">Nama</label>
                    <input type="text" id="newWhUserName" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fs-8 fw-bold">Email</label>
                    <input type="email" id="newWhUserEmail" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label fs-8 fw-bold">Role</label>
                    <select id="newWhUserRole" class="form-select form-select-sm">
                        <option value="Operator">Operator</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary fw-bold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const staticWhUsers = @json($initialUsers);
let nextWhUserId = 10;

function renderWhUsersTable() {
    document.getElementById('warehouseUsersTableBody').innerHTML = staticWhUsers.map((user) => {
        const del = user.is_deleted;
        return `
            <tr class="${del ? 'opacity-60 bg-slate-50 dark:bg-slate-800/20 soft-deleted-row' : ''}">
                <td class="ps-4"><strong class="text-dark">${user.name}</strong></td>
                <td class="fs-8 text-muted">${user.email}</td>
                <td><span class="badge ${user.role === 'Admin' ? 'bg-primary' : 'bg-secondary'}">${user.role}</span></td>
                <td>${del ? '<span class="badge bg-danger-subtle text-danger border border-danger">Deleted</span>' : '<span class="badge bg-success-subtle text-success">Active</span>'}</td>
                <td class="pe-4 text-end">
                    ${del
                        ? `<button type="button" class="btn btn-sm btn-outline-success" onclick="toggleWhUserTrash(${user.id}, false)"><i class="fa-solid fa-rotate-left"></i> Restore</button>`
                        : `<button type="button" class="btn btn-sm btn-light border text-danger" onclick="toggleWhUserTrash(${user.id}, true)"><i class="fa-solid fa-trash"></i></button>`}
                </td>
            </tr>
        `;
    }).join('');
}

function toggleWhUserTrash(id, isDeleted) {
    const found = staticWhUsers.find(u => u.id === id);
    if (!found) return;
    found.is_deleted = isDeleted;
    renderWhUsersTable();
    if (typeof window.showAppToast === 'function') {
        window.showAppToast(isDeleted ? 'User di-soft delete (UI statis).' : 'User di-restore (UI statis).', isDeleted ? 'warning' : 'success');
    }
}

function handleAddWarehouseUser(e) {
    e.preventDefault();
    staticWhUsers.unshift({
        id: ++nextWhUserId,
        name: document.getElementById('newWhUserName').value.trim(),
        email: document.getElementById('newWhUserEmail').value.trim(),
        role: document.getElementById('newWhUserRole').value,
        is_deleted: false,
    });
    bootstrap.Modal.getInstance(document.getElementById('addWarehouseUserModal'))?.hide();
    e.target.reset();
    renderWhUsersTable();
    if (typeof window.showAppToast === 'function') {
        window.showAppToast('User ditambahkan ke daftar statis.', 'success');
    }
}

document.addEventListener('DOMContentLoaded', renderWhUsersTable);
</script>
@endpush
