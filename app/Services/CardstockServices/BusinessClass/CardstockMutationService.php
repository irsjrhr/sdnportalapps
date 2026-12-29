<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockCountingAuditTrail;
use App\Models\Rbac\User;
use App\Services\CardstockServices\CardstockScopeService;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use App\Support\DateTime\AppDateTime;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

/**
 * Business Service untuk Log Mutasi & Pergerakan Stok Cardstock (/cardstock/mutations).
 * Membaca audit trail terpaginasi dari cardstock_counting_audit_trails sesuai cakupan cabang user.
 */
class CardstockMutationService extends BaseBusinessService
{
    private CardstockScopeService $scopeService;

    public function __construct()
    {
        $this->scopeService = app(CardstockScopeService::class);
    }

    /**
     * Mengambil opsi filter Log Mutasi Stok (Cabang sesuai scope & tanggal default Hari Ini).
     */
    public function get_filters(): array
    {
        $user = $this->resolveUser();
        $cabangs = $user ? $this->scopeService->getAccessibleCabangs($user) : collect();

        return ResponseContract::success_ok('Filter log mutasi dimuat.', [
            'cabangs' => $cabangs,
            'default_date' => AppDateTime::today(),
        ]);
    }

    /**
     * Mengambil daftar log mutasi stok terpaginasi dari cardstock_counting_audit_trails.
     */
    public function get_data(): array
    {
        $user = $this->resolveUser();
        if (! $user) {
            return ResponseContract::unauthorized('Sesi pengguna tidak ditemukan.');
        }

        $accessibleCodes = $this->scopeService->getAccessibleCabangCodes($user);
        $page = max(1, (int) $this->getPayloadValue('page', 1));
        $perPage = (int) $this->getPayloadValue('per_page', 15);
        $perPage = in_array($perPage, [15, 25, 50, 100], true) ? $perPage : 15;

        if (empty($accessibleCodes)) {
            $empty = new LengthAwarePaginator([], 0, $perPage, $page);

            return ResponseContract::success_ok('Log mutasi dimuat (tanpa akses cabang).', [
                'mutations' => $empty,
            ]);
        }

        $kodeCabang = strtoupper(trim((string) $this->getPayloadValue('kode_cabang', '')));
        $action = strtoupper(trim((string) $this->getPayloadValue('action', '')));
        $tipe = strtoupper(trim((string) $this->getPayloadValue('tipe', '')));
        $dateFrom = trim((string) $this->getPayloadValue('date_from', ''));
        $dateTo = trim((string) $this->getPayloadValue('date_to', ''));
        $search = trim((string) $this->getPayloadValue('search', ''));

        $targetCabangs = $accessibleCodes;
        if ($kodeCabang !== '') {
            $targetCabangs = in_array($kodeCabang, $accessibleCodes, true) ? [$kodeCabang] : [];
        }

        if (empty($targetCabangs)) {
            $empty = new LengthAwarePaginator([], 0, $perPage, $page);

            return ResponseContract::success_ok('Log mutasi dimuat.', [
                'mutations' => $empty,
            ]);
        }

        $query = CardstockCountingAuditTrail::query()
            ->whereHas('header', function ($hq) use ($targetCabangs, $tipe, $dateFrom, $dateTo) {
                $hq->whereIn('kode_cabang', $targetCabangs);

                if ($tipe === 'IN' || $tipe === 'MASUK') {
                    $hq->where('tipe_transaksi', 'MASUK');
                } elseif ($tipe === 'OUT' || $tipe === 'KELUAR') {
                    $hq->where('tipe_transaksi', 'KELUAR');
                }

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                    $hq->whereDate('tgl_counting', '>=', $dateFrom);
                }
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                    $hq->whereDate('tgl_counting', '<=', $dateTo);
                }
            })
            ->with([
                'header.cabang:kode_cabang,nama_cabang,timezone',
                'header.kategoriKegiatan:id,code,name',
                'detail.sku:id,sku_code,sku_name',
                'actor:id,name',
            ]);

        if ($action !== '') {
            $query->where('action', $action);
        }

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(COALESCE(old_value, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(new_value, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(COALESCE(reason, \'\')) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(action) LIKE ?', [$like])
                    ->orWhereHas('header', fn ($hq) => $hq->whereRaw('LOWER(session_code) LIKE ?', [$like]))
                    ->orWhereHas('actor', fn ($aq) => $aq->whereRaw('LOWER(name) LIKE ?', [$like]))
                    ->orWhereHas('detail.sku', function ($sq) use ($like) {
                        $sq->whereRaw('LOWER(sku_code) LIKE ?', [$like])
                            ->orWhereRaw('LOWER(sku_name) LIKE ?', [$like]);
                    });
            });
        }

        $mutations = $query
            ->orderByDesc('changed_at')
            ->orderByDesc('id')
            ->paginate($perPage, ['*'], 'page', $page)
            ->withQueryString();

        return ResponseContract::success_ok('Log mutasi stok berhasil dimuat.', [
            'mutations' => $mutations,
        ]);
    }

    private function resolveUser(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }
}
