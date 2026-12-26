<?php

namespace App\Http\Controllers\BarcodeWarehouse;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UsersController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Users & Role Access Barcode Warehouse.
     *
     * @route GET /barcode-warehouse/users (barcode-warehouse.users)
     */
    public function index(): View
    {
        return view('barcode-warehouse.users');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
