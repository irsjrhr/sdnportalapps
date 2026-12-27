<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ScansController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Manage Data Scan Cardstock.
     *
     * @route GET /cardstock/scans (cardstock.scans)
     */
    public function index(): View
    {
        return view('cardstock.scans');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
