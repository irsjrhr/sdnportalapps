<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MutationsController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Log Mutasi Stok Cardstock.
     *
     * @route GET /cardstock/mutations (cardstock.mutations)
     */
    public function index(): View
    {
        return view('cardstock.mutations');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
