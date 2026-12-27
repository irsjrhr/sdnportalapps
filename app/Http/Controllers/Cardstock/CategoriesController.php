<?php

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Shell & UI Statis)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Master Kategori Barang Cardstock.
     *
     * @route GET /cardstock/categories (cardstock.categories)
     */
    public function index(): View
    {
        return view('cardstock.categories');
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Data / API)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
}
