<?php

namespace App\Http\Controllers\BarcodeWarehouse;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Kategori Barang Warehouse.
     *
     * @route GET /barcode-warehouse/categories (barcode-warehouse.categories)
     */
    public function index(): View
    {
        return view('barcode-warehouse.categories');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
