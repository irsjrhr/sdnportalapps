<?php

namespace App\Http\Controllers\BarcodeWarehouse;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ItemsController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Barang & Barcode Warehouse.
     *
     * @route GET /barcode-warehouse/items (barcode-warehouse.items)
     */
    public function index(): View
    {
        return view('barcode-warehouse.items');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
