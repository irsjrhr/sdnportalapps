<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Dashboard Inventory Cardstock.
     *
     * @route GET /cardstock/dashboard (cardstock.dashboard)
     */
    public function index(): View
    {
        return view('cardstock.dashboard');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
