<?php

declare(strict_types=1);

namespace App\Services\CardstockServices\BusinessClass;

use App\Models\Cardstock\CardstockKategoriKegiatan;
use App\Models\Cardstock\CardstockKategoriKegiatanRule;
use App\Services\Core\Pattern\BaseBusinessService;
use App\Services\Core\Pattern\ResponseContract;
use Illuminate\Support\Facades\DB;

class KategoriKegiatanService extends BaseBusinessService
{
    public const ALLOWED_COMBOS = [
        'MASUK|GOOD',
        'MASUK|BAD',
        'KELUAR|GOOD',
        'KELUAR|BAD',
    ];

    /**
     * Mengambil daftar Kategori Kegiatan beserta aturan kombinasi (tipe x lokasi) terpaginasi.
     */
    public function get_data(): array
    {
        $search = trim((string) $this->getPayloadValue('search', ''));
        $status = trim((string) $this->getPayloadValue('status', ''));
        $perPage = (int) $this->getPayloadValue('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 10;

        $query = CardstockKategoriKegiatan::query()
            ->with(['rules' => fn ($q) => $q->where('is_active', true)->orderBy('tipe_transaksi')->orderBy('lokasi_stok')]);

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(code) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(name) LIKE ?', [$like]);
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return ResponseContract::success_ok('Data Kategori Kegiatan dimuat.', [
            'categories' => $query->orderBy('code')->paginate($perPage)->withQueryString(),
        ]);
    }

    /**
     * Mengambil daftar kategori kegiatan aktif + aturan kombinasi valid (untuk Picker Layar 1).
     */
    public function get_active_rules(): array
    {
        $categories = CardstockKategoriKegiatan::query()
            ->where('is_active', true)
            ->with(['rules' => fn ($q) => $q->where('is_active', true)->orderBy('tipe_transaksi')->orderBy('lokasi_stok')])
            ->orderBy('name')
            ->get();

        return ResponseContract::success_ok('Aturan kategori aktif dimuat.', [
            'categories' => $categories,
        ]);
    }

    /**
     * Menyimpan Kategori Kegiatan baru beserta matriks aturan kombinasi valid.
     */
    public function store(): array
    {
        $code = strtoupper(trim((string) $this->getPayloadValue('code', '')));
        $name = trim((string) $this->getPayloadValue('name', ''));
        $combos = $this->normalizeCombos($this->getPayloadValue('combos', []));

        if ($code === '' || $name === '') {
            return ResponseContract::error_validation('Kode dan Nama Kategori Kegiatan wajib diisi.');
        }

        if (empty($combos)) {
            return ResponseContract::error_validation('Pilih minimal 1 kombinasi aturan valid (Tipe Transaksi × Lokasi Stok).');
        }

        if (CardstockKategoriKegiatan::whereRaw('LOWER(code) = ?', [strtolower($code)])->exists()) {
            return ResponseContract::error_validation("Kode kategori '{$code}' sudah terdaftar.");
        }

        $category = DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($code, $name, $combos) {
            $cat = CardstockKategoriKegiatan::create([
                'code' => $code,
                'name' => $name,
                'is_active' => true,
            ]);

            foreach ($combos as [$tipe, $lokasi]) {
                CardstockKategoriKegiatanRule::create([
                    'kategori_kegiatan_id' => $cat->id,
                    'tipe_transaksi' => $tipe,
                    'lokasi_stok' => $lokasi,
                    'is_active' => true,
                ]);
            }

            return $cat->load('rules');
        });

        return ResponseContract::success_created("Kategori Kegiatan '{$category->name}' berhasil ditambahkan.", [
            'category' => $category,
        ]);
    }

    /**
     * Memperbarui Kategori Kegiatan dan menyinkronkan matriks kombinasi valid (Hard Delete untuk aturan yang tidak dipilih).
     */
    public function update(): array
    {
        $id = (int) $this->getPayloadValue('kategori_id', 0);
        $cat = CardstockKategoriKegiatan::find($id);
        if (! $cat) {
            return ResponseContract::error_not_found('Kategori Kegiatan tidak ditemukan.');
        }

        $code = strtoupper(trim((string) $this->getPayloadValue('code', $cat->code)));
        $name = trim((string) $this->getPayloadValue('name', $cat->name));
        $combos = $this->normalizeCombos($this->getPayloadValue('combos', []));

        if (empty($combos)) {
            return ResponseContract::error_validation('Pilih minimal 1 kombinasi aturan valid (Tipe Transaksi × Lokasi Stok).');
        }

        if (CardstockKategoriKegiatan::whereRaw('LOWER(code) = ?', [strtolower($code)])->where('id', '!=', $cat->id)->exists()) {
            return ResponseContract::error_validation("Kode kategori '{$code}' sudah digunakan.");
        }

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($cat, $code, $name, $combos) {
            $cat->update([
                'code' => $code,
                'name' => $name,
            ]);

            $desiredKeys = array_map(fn ($pair) => $pair[0] . '|' . $pair[1], $combos);
            $existing = CardstockKategoriKegiatanRule::where('kategori_kegiatan_id', $cat->id)->get();
            $existingMap = $existing->keyBy(fn ($r) => $r->tipe_transaksi . '|' . $r->lokasi_stok);

            foreach ($existingMap as $key => $rule) {
                if (! in_array($key, $desiredKeys, true)) {
                    $rule->delete();
                } elseif (! $rule->is_active) {
                    $rule->update(['is_active' => true]);
                }
            }

            foreach ($combos as [$tipe, $lokasi]) {
                $key = $tipe . '|' . $lokasi;
                if (! $existingMap->has($key)) {
                    CardstockKategoriKegiatanRule::create([
                        'kategori_kegiatan_id' => $cat->id,
                        'tipe_transaksi' => $tipe,
                        'lokasi_stok' => $lokasi,
                        'is_active' => true,
                    ]);
                }
            }
        });

        return ResponseContract::success_ok("Kategori Kegiatan '{$name}' berhasil diperbarui.");
    }

    /**
     * Menghapus permanen (Hard Delete) Kategori Kegiatan beserta aturan kombinasinya.
     */
    public function destroy(): array
    {
        $id = (int) $this->getPayloadValue('kategori_id', 0);
        $cat = CardstockKategoriKegiatan::find($id);
        if (! $cat) {
            return ResponseContract::error_not_found('Kategori Kegiatan tidak ditemukan.');
        }

        $name = $cat->name;

        DB::connection('pqsql_db_sdnportalapps')->transaction(function () use ($cat) {
            CardstockKategoriKegiatanRule::where('kategori_kegiatan_id', $cat->id)->get()->each->delete();
            $cat->delete();
        });

        return ResponseContract::success_ok("Kategori '{$name}' berhasil dihapus permanen.");
    }

    /**
     * @param  mixed  $raw
     * @return array<int, array{0: string, 1: string}>
     */
    private function normalizeCombos(mixed $raw): array
    {
        if (! is_array($raw)) {
            return [];
        }

        $pairs = [];
        foreach ($raw as $item) {
            $val = strtoupper(trim((string) $item));
            if (in_array($val, self::ALLOWED_COMBOS, true)) {
                $parts = explode('|', $val);
                $pairs[$val] = [$parts[0], $parts[1]];
            }
        }

        return array_values($pairs);
    }
}
