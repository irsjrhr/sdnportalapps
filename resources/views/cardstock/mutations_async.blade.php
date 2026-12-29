@php
    $actionBadgeMap = [
        'ITEM_ADDED' => ['label' => 'Scan Baru', 'class' => 'bg-success-subtle text-success border-success-subtle'],
        'ITEM_UPDATED' => ['label' => 'Koreksi Qty', 'class' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle'],
        'ITEM_DELETED' => ['label' => 'Hapus Item', 'class' => 'bg-danger-subtle text-danger border-danger-subtle'],
        'HEADER_CREATED' => ['label' => 'Sesi Baru', 'class' => 'bg-primary-subtle text-primary border-primary-subtle'],
    ];
@endphp

<div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 fs-7">
            <thead class="table-light fs-8 text-uppercase text-muted">
                <tr>
                    <th class="ps-4">Waktu</th>
                    <th>Sesi &amp; Barang</th>
                    <th>Cabang &amp; Kategori</th>
                    <th>Tipe &amp; Aksi</th>
                    <th>Nilai Sebelum</th>
                    <th>Nilai Sesudah</th>
                    <th class="pe-4">Petugas &amp; Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutations ?? [] as $m)
                    @php
                        $header = $m->header;
                        $tz = $header?->cabang?->timezone ?? \App\Support\DateTime\AppDateTime::defaultTimezone();
                        $waktu = \App\Support\DateTime\AppDateTime::formatDateTime($m->changed_at, $tz);
                        $isOut = ($header?->tipe_transaksi === 'KELUAR');
                        $sku = $m->detail?->sku;
                        $actMeta = $actionBadgeMap[$m->action] ?? ['label' => $m->action, 'class' => 'bg-light text-dark border'];
                    @endphp
                    <tr>
                        <td class="ps-4 fs-8 text-muted text-nowrap">{{ $waktu }}</td>
                        <td>
                            <strong class="text-dark d-block">
                                {{ $sku ? $sku->sku_name : ($header?->session_code ?? '-') }}
                            </strong>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <span class="badge bg-light text-dark border font-mono fs-9">{{ $header?->session_code ?? '-' }}</span>
                                @if ($sku)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono fs-9">{{ $sku->sku_code }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="fs-8 text-secondary">
                            <div class="fw-semibold text-dark">{{ $header?->kode_cabang ?? '-' }} · {{ $header?->cabang?->nama_cabang ?? '' }}</div>
                            <span class="fs-9 text-muted">{{ $header?->kategoriKegiatan?->name ?? '-' }} · {{ $header?->lokasi_stok ?? 'GOOD' }}</span>
                        </td>
                        <td class="text-nowrap">
                            @if ($isOut)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle me-1">OUT</span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle me-1">IN</span>
                            @endif
                            <span class="badge border {{ $actMeta['class'] }} fs-9">{{ $actMeta['label'] }}</span>
                        </td>
                        <td class="font-mono fs-8 text-muted">{{ $m->old_value ?: '-' }}</td>
                        <td class="font-mono fs-8 fw-bold text-primary">{{ $m->new_value ?: '-' }}</td>
                        <td class="pe-4 fs-8">
                            <div class="fw-semibold text-dark">{{ $m->actor?->name ?? 'System' }}</div>
                            @if ($m->reason)
                                <div class="fs-9 text-muted">{{ $m->reason }}</div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-right-left fs-2 d-block mb-2 opacity-25"></i>
                            <div class="fw-semibold text-dark">Belum ada log mutasi stok untuk filter &amp; periode ini</div>
                            <small>Coba ubah rentang tanggal pada kalender atau lakukan transaksi scan barang.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($mutations && $mutations->total() > 0)
        <div class="px-4 py-3 border-top bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="fs-8 text-muted">
                Menampilkan <strong>{{ $mutations->firstItem() }}</strong>–<strong>{{ $mutations->lastItem() }}</strong>
                dari <strong>{{ $mutations->total() }}</strong> log mutasi
            </div>
            <div>
                {{ $mutations->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
