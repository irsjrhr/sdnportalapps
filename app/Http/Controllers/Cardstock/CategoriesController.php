<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\KategoriKegiatanFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & Partial HTML Async)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Kategori Kegiatan & Matriks Rules Cardstock.
     *
     * @route GET /master/cardstock/categories (cardstock.categories)
     */
    public function index(): View
    {
        return view('cardstock.categories');
    }

    /**
     * Memuat partial HTML tabel Kategori Kegiatan & Rules secara asynchronous.
     *
     * @route GET /master/cardstock/categories/async (cardstock.categories.async)
     */
    public function indexAsync(Request $request): View
    {
        $res = KategoriKegiatanFacade::execute('get_data', $request->only(['search', 'status', 'per_page']), recordLog: false);

        return view('cardstock.categories_async', [
            'categories' => $res['data']['categories'] ?? collect(),
            'dbError' => ($res['success'] ?? false) ? null : ($res['message'] ?? 'Gagal memuat Kategori Kegiatan.'),
        ]);
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Mutasi Data via 3-Tier Services Pipeline)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menyimpan Kategori Kegiatan baru beserta matriks kombinasi valid (tipe x lokasi).
     *
     * @route POST /master/api-data/cardstock/categories (cardstock.categories.store)
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:40',
            'name' => 'required|string|max:120',
            'combos' => 'required|array|min:1',
            'combos.*' => 'string|in:MASUK|GOOD,MASUK|BAD,KELUAR|GOOD,KELUAR|BAD',
        ]);

        $res = KategoriKegiatanFacade::execute('store', $validated);

        return $this->crudResponse($request, $res, 'cardstock.categories', 'Gagal menambah Kategori Kegiatan.');
    }

    /**
     * Memperbarui Kategori Kegiatan & aturan kombinasinya tanpa hard delete.
     *
     * @route PUT /master/api-data/cardstock/categories/{id} (cardstock.categories.update)
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:40',
            'name' => 'required|string|max:120',
            'combos' => 'required|array|min:1',
            'combos.*' => 'string|in:MASUK|GOOD,MASUK|BAD,KELUAR|GOOD,KELUAR|BAD',
        ]);

        $validated['kategori_id'] = $id;
        $res = KategoriKegiatanFacade::execute('update', $validated);

        return $this->crudResponse($request, $res, 'cardstock.categories', 'Gagal memperbarui Kategori Kegiatan.');
    }

    /**
     * Toggle status aktif/nonaktif Kategori Kegiatan (tanpa hard delete).
     *
     * @route PATCH /master/api-data/cardstock/categories/{id}/toggle-active (cardstock.categories.toggle-active)
     */
    public function toggleActive(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $res = KategoriKegiatanFacade::execute('toggle_active', ['kategori_id' => $id]);

        return $this->crudResponse($request, $res, 'cardstock.categories', 'Gagal mengubah status Kategori Kegiatan.');
    }
}
