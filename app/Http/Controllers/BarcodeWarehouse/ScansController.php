<?php

namespace App\Http\Controllers\BarcodeWarehouse;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ScansController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Manage Data Scan Barcode Warehouse.
     *
     * @route GET /barcode-warehouse/scans (barcode-warehouse.scans)
     */
    public function index(): View
    {
        return view('barcode-warehouse.scans');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
