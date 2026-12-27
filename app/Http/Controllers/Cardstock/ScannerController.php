<?php

declare(strict_types=1);

namespace App\Http\Controllers\Cardstock;

use App\Http\Controllers\Controller;
use App\Services\CardstockServices\FaceCade\CountingPickerFacade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Terminal Scanner Cardstock (/cardstock/scanner).
 * 0-Query HTTP Interface yang mendelegasikan seluruh logika bisnis ke CountingPickerFacade.
 */
class ScannerController extends Controller
{
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: VIEW / CLIENT FE (Rendering Terminal Scanner & Riwayat Operator)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Menampilkan halaman Terminal Scanner Cardstock.
     *
     * @route GET /cardstock/scanner (cardstock.scanner)
     */
    public function index(): View
    {
        $contextResult = CountingPickerFacade::execute('get_context_options', [], false, false);
        $data = $contextResult['data'] ?? [];

        return view('cardstock.scanner', [
            'cabangs' => $data['cabangs'] ?? [],
            'categories' => $data['categories'] ?? [],
            'hasAllCabangAccess' => (bool) ($data['has_all_cabang_access'] ?? false),
        ]);
    }

    /**
     * Mengambil daftar baris item riwayat scan operator (Read-Only, dikelompokkan per cabang).
     *
     * @route GET /cardstock/scanner/operator-logs (cardstock.scanner.operator-logs)
     */
    public function operatorLogs(): JsonResponse
    {
        $result = CountingPickerFacade::execute('get_operator_logs', [], false, false);

        return response()->json($result, (int) ($result['http_status'] ?? 200));
    }

    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    // SECTION: SERVICE / SERVER BE (Operasi Mutasi Terminal Scanner)
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

    /**
     * Quick Commit (1x Konfirmasi): langsung menyimpan item scan sebagai transaksi valid.
     *
     * @route POST /cardstock/api-data/counting/quick-commit (cardstock.counting.quick-commit)
     */
    public function quickCommit(Request $request): JsonResponse
    {
        $result = CountingPickerFacade::execute('quickCommit', [
            'kode_cabang' => $request->input('kode_cabang'),
            'kategori_kegiatan_id' => $request->input('kategori_kegiatan_id'),
            'tipe_transaksi' => $request->input('tipe_transaksi'),
            'lokasi_stok' => $request->input('lokasi_stok'),
            'entries' => $request->input('entries', []),
        ]);

        return response()->json($result, (int) ($result['http_status'] ?? 200));
    }
}
