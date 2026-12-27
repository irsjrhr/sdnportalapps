<?php

declare(strict_types=1);

namespace App\Services\CardstockServices;

use App\Models\Hr\Cabang;
use App\Models\Hr\KaryawanCabang;
use App\Models\Rbac\User;
use App\Models\Hr\UserKaryawan;
use Illuminate\Support\Collection;

/**
 * Helper terpusat untuk cakupan akses cabang Cardstock berbasis Master HR eksisting
 * (users_karyawan 1:1 & karyawan_cabang 1:N) serta hak akses global HO_ALL.
 */
class CardstockScopeService
{
    public const DEFAULT_TIMEZONE = 'Asia/Jakarta';

    /**
     * Memeriksa apakah user memiliki akses lintas seluruh cabang (HO_ALL).
     */
    public function hasAllCabangAccess(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('super admin')) {
            return true;
        }

        return $user->can('cardstock.scope.all');
    }

    /**
     * Mengembalikan daftar kode_cabang aktif yang boleh diakses user.
     *
     * @return array<int, string>
     */
    public function getAccessibleCabangCodes(?User $user): array
    {
        if (! $user) {
            return [];
        }

        if ($this->hasAllCabangAccess($user)) {
            return Cabang::query()
                ->where('is_active', true)
                ->orderBy('kode_cabang')
                ->pluck('kode_cabang')
                ->all();
        }

        $userKaryawan = UserKaryawan::query()
            ->with('karyawan')
            ->where('id_user', $user->id)
            ->first();

        if (! $userKaryawan || ! $userKaryawan->karyawan) {
            return [];
        }

        $nik = $userKaryawan->nik;
        $primaryCabang = $userKaryawan->karyawan->kode_cabang;

        $multiCabangs = KaryawanCabang::query()
            ->where('nik', $nik)
            ->pluck('kode_cabang')
            ->all();

        $codes = array_values(array_unique(array_filter(array_merge([$primaryCabang], $multiCabangs))));

        if (empty($codes)) {
            return [];
        }

        return Cabang::query()
            ->whereIn('kode_cabang', $codes)
            ->where('is_active', true)
            ->orderBy('kode_cabang')
            ->pluck('kode_cabang')
            ->all();
    }

    /**
     * Mengembalikan koleksi model Cabang aktif yang boleh diakses user.
     *
     * @return Collection<int, Cabang>
     */
    public function getAccessibleCabangs(?User $user): Collection
    {
        $codes = $this->getAccessibleCabangCodes($user);
        if (empty($codes)) {
            return collect();
        }

        return Cabang::query()
            ->whereIn('kode_cabang', $codes)
            ->orderBy('kode_cabang')
            ->get();
    }

    /**
     * Memeriksa apakah user berhak mengakses kode_cabang tertentu (anti-IDOR).
     */
    public function canAccessCabang(?User $user, string $kodeCabang): bool
    {
        if (! $user || trim($kodeCabang) === '') {
            return false;
        }

        $normalized = strtoupper(trim($kodeCabang));

        return in_array($normalized, $this->getAccessibleCabangCodes($user), true);
    }

    /**
     * Mengambil timezone lokal cabang (Asia/Jakarta, Asia/Makassar, atau Asia/Jayapura).
     */
    public function getCabangTimezone(string $kodeCabang): string
    {
        $tz = Cabang::query()
            ->where('kode_cabang', strtoupper(trim($kodeCabang)))
            ->value('timezone');

        return in_array($tz, ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'], true)
            ? $tz
            : self::DEFAULT_TIMEZONE;
    }
}
