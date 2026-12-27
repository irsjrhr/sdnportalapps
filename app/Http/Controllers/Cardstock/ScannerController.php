<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ScannerController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Terminal Scanner (IN / OUT) Cardstock.
     *
     * @route GET /cardstock/scanner (cardstock.scanner)
     */
    public function index(): View
    {
        return view('cardstock.scanner');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
