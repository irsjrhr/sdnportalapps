# Pattern Fitur View Async (Standar Modul Master & Fitur Baru)

Pattern ini digunakan sebagai standar resmi untuk seluruh fitur list/tabel asynchronous dan dashboard analitik di **SDN Portal Apps** (`sdnportalapps`, mengacu pada implementasi di `Master\DashboardController`, `UsersController`, `RoleController`, `PermissionController`, dan `ModuleController`).

---

## 1. Struktur File per Menu
- **Facade**: `app/Services/{Domain}Services/FaceCade/{Menu}Facade.php`
- **Business Service**: `app/Services/{Domain}Services/BusinessClass/{Menu}Service.php` (`get_filters()`, `get_data()`, `store()`, `update()`, `destroy()`)
- **Controller**: `app/Http/Controllers/{Module}/{Menu}Controller.php` (0-Query HTTP Interface + PHPDoc di setiap method)
- **View Shell**: `resources/views/{module}/{menu}/index.blade.php`
- **View Async Partial**: `resources/views/{module}/{menu}/index_async.blade.php`

---

## 2. Pola Route (`routes/web.php`)
Pisahkan **SECTION FE** dan **SECTION BE** tanpa `Route::prefix(...)`:
```php
// ++++++ {MENU} (SECTION FE)
// [FE - PAGE]
Route::get('/{module}/{menu}', [{Menu}Controller::class, 'index'])
    ->can('{module}.{menu}.view')
    ->name('{module}.{menu}');
// [FE - ASYNC]
Route::get('/{module}/{menu}/async', [{Menu}Controller::class, 'indexAsync'])
    ->can('{module}.{menu}.view')
    ->name('{module}.{menu}.async');
// ++++++ END OF {MENU}

// ++++++ {MENU} (SECTION BE - api-data, di bawah middleware auth tanpa permission middleware)
Route::post('/{module}/api-data/{menu}', [{Menu}Controller::class, 'store'])->name('{module}.{menu}.store');
Route::put('/{module}/api-data/{menu}/{{param}}', [{Menu}Controller::class, 'update'])->name('{module}.{menu}.update');
Route::delete('/{module}/api-data/{menu}/{{param}}', [{Menu}Controller::class, 'destroy'])->name('{module}.{menu}.destroy');
// ++++++ END OF {MENU}
```

---

## 3. Pola Controller (`0-Query` via `Facade::execute`)
```php
// +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
// SECTION: VIEW / CLIENT FE (Rendering Shell & Partial HTML Async)
// +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

/**
 * Menampilkan halaman utama {Menu} beserta data dropdown filter.
 */
public function index(): View
{
    $res = {Menu}Facade::execute('get_filters', recordLog: false);
    // extract filter data...
    return view('{module}.{menu}.index');
}

/**
 * Memuat partial HTML tabel daftar {Menu} secara asynchronous dengan filter & paginasi.
 */
public function indexAsync(Request $request): View
{
    $res = {Menu}Facade::execute('get_data', $request->only(['search', 'per_page']), recordLog: false);

    return view('{module}.{menu}.index_async', [
        'items' => $res['data']['items'] ?? collect(),
        'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat data.'),
    ]);
}
```
> Seluruh operasi `GET` pada Business Service menggunakan prefix `get_*` dan dipanggil dengan `recordLog: false`. Operasi `store`, `update`, `destroy` menggunakan default `recordLog: true` agar tercatat di `log_services`.

---

## 4. Pola View Shell (`index.blade.php`)
1. **Form Filter Berbasis Tombol Submit (DILARANG Live-Typing AJAX)**:
   - **WAJIB** hanya memicu `AppApi.loadHtml(...)` saat form di-submit lewat tombol **Cari** (`$('#filterForm').on('submit', ...)`) atau tombol **Reset**. **DILARANG** memasang event `input` / `keyup` / `change` yang otomatis menembak request AJAX ke server setiap kali user mengetik atau mengganti dropdown filter.
   ```html
   <form id="filterForm" class="d-flex flex-wrap align-items-center gap-2">
       <input type="text" class="form-control fs-7" id="filterSearch" placeholder="Cari...">
       <select class="form-select fs-7" id="filterPerPage" style="width: 110px;">
           <option value="10">10 / hal</option>
           <option value="25">25 / hal</option>
           <option value="50">50 / hal</option>
           <option value="100">100 / hal</option>
       </select>
       <button type="submit" class="btn btn-outline-primary fs-7 fw-semibold">
           <i class="fa-solid fa-magnifying-glass me-1"></i> Cari
       </button>
       <button type="button" class="btn btn-light border fs-7" id="btnResetFilter" title="Reset Filter">
           <i class="fa-solid fa-rotate-left"></i>
       </button>
   </form>
   ```
2. **Kontainer Async + Generic `AppApi` (`public/assets/js/api-client.js`) + Event Delegation**:
   - `AppApi` otomatis menangani `X-CSRF-TOKEN`, loading overlay pada `container`, spinner pada `button`, ekstraksi error Laravel, Toast notification (`window.showAppToast`), serta console debug log.
   - Untuk modal edit, arahkan `action` form ke `url('{module}/api-data/{menu}')`, dan ikat seluruh form Tambah, Edit, serta Hapus (`.form-delete-async`) dengan `AppApi.bindCrud(...)` agar seluruh operasi CRUD berjalan secara *asynchronous* (tanpa reload halaman, otomatis menutup modal, menampilkan Bootstrap 5 Toast, dan me-refresh tabel async):
   ```javascript
   $(document).on('click', '.btn-edit-item', function () {
       $('#editItemForm').attr('action', "{{ url('{module}/api-data/{menu}') }}/" + $(this).data('id'));
   });

   AppApi.bindCrud({
       addForm: '#addItemModal form',
       editForm: '#editItemForm',
       onReload: function () { loadDataAsync(); }
   });
   ```
   - Pada controller mutasi (`store`, `update`, `destroy`), gunakan `$this->crudResponse($request, $res, '{module}.{menu}', 'Pesan fallback')` dari `Controller` dasar agar otomatis mengembalikan `JsonResponse` saat request AJAX/JSON.

---

## 5. Pola View Partial (`index_async.blade.php`)
- **Untuk Halaman Tabel**: tampilkan `$dbError` jika ada, render tabel Bootstrap 5 (`@forelse`), dan tampilkan `{{ $items->links('pagination::bootstrap-5') }}` di footer card.
- **Untuk Halaman Dashboard Analitik** (seperti `master/dashboard/index_async.blade.php`): tampilkan KPI cards + `<canvas>` grafik **Chart.js** dengan data JSON dalam `<script type="application/json" id="...">` yang di-render lewat callback `onSuccess` milik `AppApi.loadHtml(...)`.
