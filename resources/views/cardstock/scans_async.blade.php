@if (empty($groups))
    <div class="card border rounded-4 shadow-xs bg-white p-5 text-center">
        <i class="fa-regular fa-calendar-xmark fs-1 text-muted opacity-50 mb-2"></i>
        <h6 class="fw-bold text-dark mb-1">Tidak Ada Data yang Cocok</h6>
        <p class="fs-8 text-muted mb-0">Coba ubah kata kunci, cabang, atau rentang tanggal pada kalender.</p>
    </div>
@else
    <div class="d-flex flex-column gap-4">
        @foreach ($groups as $gIdx => $grp)
            @php
                $collapseId = 'collapse-branch-' . $gIdx;
                $rows = $grp['rows'] ?? [];
            @endphp
            <div class="card border rounded-4 shadow-xs bg-white overflow-hidden">
                <div class="p-3 border-bottom bg-light d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary text-white fw-bold d-flex align-items-center justify-content-center shadow-xs" style="width: 40px; height: 40px;">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <h6 class="fw-extrabold text-dark mb-0">{{ $grp['branch_name'] }}</h6>
                                <span class="badge bg-white text-dark border font-mono fs-9">{{ $grp['branch_code'] }}</span>
                                <span class="badge bg-white text-dark border fs-9">{{ count($rows) }} Item</span>
                            </div>
                            <span class="fs-9 text-muted">{{ $grp['branch_address'] }}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if (($grp['in_count'] ?? 0) > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle fs-9">{{ $grp['in_count'] }} IN</span>
                        @endif
                        @if (($grp['out_count'] ?? 0) > 0)
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-9">{{ $grp['out_count'] }} OUT</span>
                        @endif
                        <button type="button" class="btn btn-sm btn-light border px-2 py-1" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}" aria-expanded="true">
                            <i class="fa-solid fa-chevron-down fs-9"></i>
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="{{ $collapseId }}">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 fs-7">
                            <thead class="table-light fs-8 text-uppercase text-muted">
                                <tr>
                                    <th class="ps-4">Barcode</th>
                                    <th>SKU</th>
                                    <th>Nama Barang</th>
                                    <th>Tipe</th>
                                    <th>Qty</th>
                                    <th>UOM</th>
                                    <th>Operator &amp; Waktu</th>
                                    <th class="pe-4 text-end">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $scan)
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-light text-dark border font-mono">{{ $scan['barcode'] }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono">{{ $scan['sku'] }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-dark d-block">{{ $scan['item_name'] }}</strong>
                                            <span class="fs-9 text-muted">{{ $scan['category_name'] }}</span>
                                        </td>
                                        <td>
                                            @if ($scan['type'] === 'OUT')
                                                <span class="badge bg-danger text-white px-2.5 py-1"><i class="fa-solid fa-arrow-up me-1"></i> OUT</span>
                                            @else
                                                <span class="badge bg-success text-white px-2.5 py-1"><i class="fa-solid fa-arrow-down me-1"></i> IN</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-dark font-mono">{{ $scan['qty_display'] }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark border font-mono">{{ $scan['uom'] }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-dark d-block fs-8">{{ $scan['operator_name'] }}</strong>
                                            <span class="text-muted fs-9">{{ $scan['scan_date_label'] }}</span>
                                        </td>
                                        <td class="pe-4 text-end text-nowrap">
                                            @can('cardstock.scans.update')
                                                <button type="button" class="btn btn-sm btn-light border text-primary me-1 btn-edit-scan"
                                                        data-id="{{ $scan['id'] }}"
                                                        data-version="{{ $scan['version'] }}"
                                                        data-name="{{ $scan['item_name'] }}"
                                                        data-qty="{{ $scan['qty_display'] }}"
                                                        data-uom-id="{{ $scan['uom_id'] }}"
                                                        data-uoms='@json($scan['available_uoms'])'
                                                        title="Edit Qty / UoM">
                                                    <i class="fa-solid fa-pen"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-light border text-danger btn-delete-scan"
                                                        data-id="{{ $scan['id'] }}" data-sku="{{ $scan['sku'] }}" title="Hapus Permanen">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
