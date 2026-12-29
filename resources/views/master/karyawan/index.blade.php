@extends('layouts.app')

@php
    $pageTitle = 'Master Karyawan - Syncboard';
    $currentPage = 'karyawan';
    $currentModule = 'master';
@endphp

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
@endpush

@section('content')
<section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div class="project-title-area d-flex align-items-center gap-3">
        <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
            <i class="fa-solid fa-id-card-clip fs-4"></i>
        </div>
        <div>
            <h1 class="project-title h3 fw-extrabold mb-0">Master Karyawan &amp; Users Karyawan</h1>
            <span class="text-muted fs-7">Kelola data karyawan (cabang, departemen, jabatan) dan mapping akun pada pivot <code>users_karyawan</code></span>
        </div>
    </div>
    @can('master.karyawan.create')
        <button type="button" class="btn btn-primary btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#karyawanModal" id="btnAddKaryawan">
            <i class="fa-solid fa-plus me-1"></i> Tambah Karyawan
        </button>
    @endcan
</section>

<div class="view-wrapper flex-grow-1 p-4">
    <div class="card shadow-sm border rounded-4 bg-white p-4">
        <form id="filterKaryawanForm" class="row g-2 align-items-center mb-3">
            <div class="col-12 col-md-3">
                <input type="text" class="form-control form-control-sm" id="filterSearch" placeholder="Cari NIK, nama, atau No. HP...">
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" id="filterCabang">
                    <option value="">Semua Cabang</option>
                    @foreach ($cabangs ?? [] as $c)
                        <option value="{{ $c->kode_cabang }}">{{ $c->nama_cabang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" id="filterDept">
                    <option value="">Semua Departemen</option>
                    @foreach ($departemens ?? [] as $d)
                        <option value="{{ $d->kode_dept }}">{{ $d->nama_dept }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select form-select-sm" id="filterJabatan">
                    <option value="">Semua Jabatan</option>
                    @foreach ($jabatans ?? [] as $j)
                        <option value="{{ $j->kode_jabatan }}">{{ $j->nama_jabatan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <select class="form-select form-select-sm" id="filterPerPage">
                    <option value="10">10 / hal</option>
                    <option value="25">25 / hal</option>
                    <option value="50">50 / hal</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fa-solid fa-magnifying-glass me-1"></i> Cari</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetFilter">Reset</button>
            </div>
        </form>

        <div id="karyawanTableContainer">
            <div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Memuat data...</div>
        </div>
    </div>
</div>

<!-- Modal Add/Edit Karyawan -->
<div class="modal fade" id="karyawanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content rounded-4 border-0 shadow-lg overflow-hidden" id="karyawanForm">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                        <i class="fa-solid fa-id-card-clip fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="karyawanModalTitle">Tambah Karyawan</h5>
                        <small class="text-muted" id="karyawanModalSubtitle">Lengkapi identitas personal, penempatan cabang/dept/jabatan, dan tautan akun user</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body bg-light p-4">
                <input type="hidden" id="karyawanEditMode" value="create">

                <!-- Section 1: Identitas Personal -->
                <div class="card border rounded-4 shadow-sm mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="badge bg-primary-subtle text-primary rounded-circle p-2"><i class="fa-regular fa-user"></i></span>
                            <h6 class="fw-bold mb-0 text-dark">1. Identitas Personal</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">NIK <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-hashtag"></i></span>
                                    <input type="text" class="form-control fs-7" name="nik" id="fNik" maxlength="20" placeholder="Mis. 202600001" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">No. KTP</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-regular fa-id-card"></i></span>
                                    <input type="text" class="form-control fs-7" name="no_ktp" id="fNoKtp" maxlength="20" placeholder="16 digit NIK KTP">
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Jenis Kelamin</label>
                                <select class="form-select form-select-sm fs-7" name="jenis_kelamin" id="fJenisKelamin">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fs-7 fw-bold">Nama Lengkap Karyawan <span class="text-danger">*</span></label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-user-tie"></i></span>
                                    <input type="text" class="form-control fs-7" name="nama_karyawan" id="fNamaKaryawan" maxlength="120" placeholder="Nama lengkap sesuai KTP" required>
                                </div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label fs-7 fw-bold">Tempat Lahir</label>
                                <input type="text" class="form-control form-control-sm fs-7" name="tempat_lahir" id="fTempatLahir" maxlength="60" placeholder="Kota lahir">
                            </div>
                            <div class="col-12 col-md-3">
                                <label class="form-label fs-7 fw-bold">Tanggal Lahir</label>
                                <input type="date" class="form-control form-control-sm fs-7" name="tanggal_lahir" id="fTanggalLahir">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">No. BPJS</label>
                                <input type="text" class="form-control form-control-sm fs-7" name="no_bpjs" id="fNoBpjs" maxlength="30" placeholder="No. BPJS Kesehatan/TK">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Status Kawin</label>
                                <select class="form-select form-select-sm fs-7" name="kode_status_kawin" id="fKodeStatusKawin">
                                    <option value="">-- Pilih Status Kawin --</option>
                                    @foreach ($statusKawins ?? [] as $skw)
                                        <option value="{{ $skw->kode_status_kawin }}">{{ $skw->kode_status_kawin }} — {{ $skw->status_kawin }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Pendidikan Terakhir</label>
                                <select class="form-select form-select-sm fs-7" name="pendidikan_terakhir" id="fPendidikanTerakhir">
                                    <option value="">-- Pilih Pendidikan --</option>
                                    @foreach (['SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'D4/S1', 'S2', 'S3'] as $pend)
                                        <option value="{{ $pend }}">{{ $pend }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Penempatan & Status Kepegawaian -->
                <div class="card border rounded-4 shadow-sm mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="badge bg-info-subtle text-info rounded-circle p-2"><i class="fa-solid fa-sitemap"></i></span>
                            <h6 class="fw-bold mb-0 text-dark">2. Penempatan Organisasi &amp; Status Kerja</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Departemen <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm fs-7" name="kode_dept" id="fKodeDept" required>
                                    <option value="">-- Pilih Departemen --</option>
                                    @foreach ($departemens ?? [] as $d)
                                        <option value="{{ $d->kode_dept }}">{{ $d->nama_dept }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Jabatan <span class="text-danger">*</span></label>
                                <select class="form-select form-select-sm fs-7" name="kode_jabatan" id="fKodeJabatan" required>
                                    <option value="">-- Pilih Jabatan --</option>
                                    @foreach ($jabatans ?? [] as $j)
                                        <option value="{{ $j->kode_jabatan }}">{{ $j->nama_jabatan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Region (<code>mst_branch_region</code>)</label>
                                <select class="form-select form-select-sm fs-7" name="kode_region" id="fKodeRegion">
                                    <option value="">-- Pilih Region --</option>
                                    @foreach ($branchRegions ?? [] as $reg)
                                        <option value="{{ $reg->territory_code }}">{{ $reg->territory_code }} — {{ $reg->region }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Status Karyawan (<code>mst_status_karyawan</code>)</label>
                                <select class="form-select form-select-sm fs-7" name="status_karyawan" id="fStatusKaryawan">
                                    @foreach ($statusKaryawans ?? [] as $sk)
                                        <option value="{{ $sk->kode_status_karyawan }}">{{ $sk->status_karyawan }} ({{ $sk->kode_status_karyawan }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Tanggal Masuk</label>
                                <input type="date" class="form-control form-control-sm fs-7" name="tanggal_masuk" id="fTanggalMasuk">
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">Status Aktif</label>
                                <select class="form-select form-select-sm fs-7" name="status_aktif_karyawan" id="fStatusAktif">
                                    <option value="1">Aktif</option>
                                    <option value="0">Non-Aktif</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">NIK Atasan</label>
                                <select class="form-select form-select-sm fs-7" name="nik_atasan" id="fNikAtasan">
                                    <option value="">-- Tidak Ada / Pilih Atasan --</option>
                                    @foreach ($atasans ?? [] as $at)
                                        <option value="{{ $at->nik }}">{{ $at->nik }} — {{ $at->nama_karyawan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label fs-7 fw-bold">Kode Jadwal</label>
                                <input type="text" class="form-control form-control-sm fs-7" name="kode_jadwal" id="fKodeJadwal" maxlength="10" placeholder="Opsional">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label fs-7 fw-bold">PIN Mesin</label>
                                <input type="text" class="form-control form-control-sm fs-7" name="pin" id="fPin" maxlength="20" placeholder="Opsional">
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label fs-7 fw-bold">Lock Location</label>
                                <select class="form-select form-select-sm fs-7" name="lock_location" id="fLockLocation">
                                    <option value="1">Ya (1)</option>
                                    <option value="0">Tidak (0)</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-2">
                                <label class="form-label fs-7 fw-bold">Lock Jam Kerja</label>
                                <select class="form-select form-select-sm fs-7" name="lock_jam_kerja" id="fLockJamKerja">
                                    <option value="1">Ya (1)</option>
                                    <option value="0">Tidak (0)</option>
                                </select>
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fs-7 fw-bold">Tanggal Non-Aktif</label>
                                <input type="date" class="form-control form-control-sm fs-7" name="tanggal_nonaktif" id="fTanggalNonaktif">
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label fs-7 fw-bold">Tanggal Off Gaji</label>
                                <input type="date" class="form-control form-control-sm fs-7" name="tanggal_off_gaji" id="fTanggalOffGaji">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Kantor Cabang & Akses Multi-Cabang (1 Loop) -->
                <div class="card border rounded-4 shadow-sm mb-3">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary-subtle text-primary rounded-circle p-2"><i class="fa-solid fa-building-user"></i></span>
                                <h6 class="fw-bold mb-0 text-dark">3. Kantor Cabang &amp; Akses Multi-Cabang <span class="text-danger">*</span></h6>
                            </div>
                            <span class="badge bg-light text-muted border fs-8" id="fCabangVisibleCount">{{ count($cabangs ?? []) }} cabang</span>
                        </div>
                        <div class="input-group input-group-sm mb-2">
                            <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="text" class="form-control fs-7" id="fCabangSearchInput" placeholder="Cari kode atau nama cabang (filter DOM)...">
                            <button type="button" class="btn btn-outline-secondary d-none" id="btnClearFCabangSearch" title="Hapus pencarian">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="border rounded-3 p-2 bg-white" style="max-height: 280px; overflow-y: auto; overflow-x: hidden;">
                            <div class="row g-2" id="fCabangAccessGroup">
                                @foreach ($cabangs ?? [] as $c)
                                    <div class="col-12 col-md-4 f-cabang-col" data-search="{{ strtolower($c->kode_cabang . ' ' . $c->nama_cabang) }}">
                                        <div class="p-2 rounded-3 border bg-light h-100 d-flex flex-column justify-content-between gap-2 f-akses-cabang-card"
                                             data-kode="{{ $c->kode_cabang }}">
                                            <div class="d-flex align-items-start justify-content-between gap-2">
                                                <label class="d-flex align-items-center gap-2 cursor-pointer mb-0 flex-grow-1" for="fAksesCabang_{{ $c->kode_cabang }}">
                                                    <input class="form-check-input m-0 f-akses-cabang-cb" type="checkbox" name="akses_cabang[]"
                                                           id="fAksesCabang_{{ $c->kode_cabang }}" value="{{ $c->kode_cabang }}">
                                                    <span class="fs-7 fw-semibold text-dark">{{ $c->nama_cabang }}</span>
                                                </label>
                                                <span class="badge bg-white text-dark border font-monospace fs-8">{{ $c->kode_cabang }}</span>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between pt-1 border-top">
                                                <label class="d-flex align-items-center gap-1 cursor-pointer mb-0 fs-8 text-muted f-primary-cabang-label" for="fKodeCabang_{{ $c->kode_cabang }}">
                                                    <input class="form-check-input m-0 f-kode-cabang-radio" type="radio" name="kode_cabang"
                                                           id="fKodeCabang_{{ $c->kode_cabang }}" value="{{ $c->kode_cabang }}" required>
                                                    <span>Jadikan Cabang Utama</span>
                                                </label>
                                                <span class="badge bg-primary text-white d-none f-primary-cabang-badge" style="font-size: 10px;">Utama</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div id="fCabangSearchEmpty" class="text-center py-4 text-muted fs-8 d-none">
                                <i class="fa-solid fa-magnifying-glass me-1"></i> Tidak ada cabang yang cocok dengan pencarian.
                            </div>
                        </div>
                        <small class="text-muted fs-8 d-block mt-2">Memilih <strong>Jadikan Cabang Utama</strong> otomatis mencentang akses multi-cabang untuk cabang tersebut.</small>
                    </div>
                </div>

                <!-- Section 4: Kontak & Alamat Domisili -->
                <div class="card border rounded-4 shadow-sm mb-0">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <span class="badge bg-success-subtle text-success rounded-circle p-2"><i class="fa-solid fa-address-book"></i></span>
                            <h6 class="fw-bold mb-0 text-dark">4. Kontak &amp; Alamat Domisili</h6>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="form-label fs-7 fw-bold">No. HP / WhatsApp</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-phone"></i></span>
                                    <input type="text" class="form-control fs-7" name="no_hp" id="fNoHp" maxlength="20" placeholder="+62 812-xxxx-xxxx">
                                </div>
                            </div>
                            <div class="col-12 col-md-8">
                                <label class="form-label fs-7 fw-bold">Alamat Domisili</label>
                                <textarea class="form-control form-control-sm fs-7" name="alamat" id="fAlamat" rows="2" maxlength="255" placeholder="Alamat lengkap tempat tinggal saat ini..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-top bg-white px-4 py-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-outline-info btn-sm rounded-3 px-3" id="btnFillDummyKaryawan">
                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i> Isi Data Dummy
                </button>
                <div class="d-flex gap-2 ms-auto">
                    <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4 shadow-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Karyawan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Modal Set Multi-Cabang Karyawan -->
<div class="modal fade" id="setCabangKaryawanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <form class="modal-content rounded-4 border-0 shadow-lg overflow-hidden" id="setCabangKaryawanForm">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 42px; height: 42px;">
                        <i class="fa-solid fa-map-location-dot fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Set Multi-Cabang Karyawan</h5>
                        <small class="text-muted">Pilih cabang akses (<code>1 Karyawan : Banyak Cabang</code>) dan lihat preview lokasi pada peta</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light p-4">
                <input type="hidden" id="scNik">
                <input type="hidden" id="scPrimaryCabang">

                <div class="row g-4">
                    <!-- Kolom Kiri: Checklist Cabang -->
                    <div class="col-12 col-lg-5">
                        <div class="card border rounded-4 shadow-sm h-100">
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 p-2.5 rounded-3 bg-light border mb-3">
                                    <div class="fs-8">
                                        <i class="fa-solid fa-id-badge text-primary me-1"></i>
                                        <strong id="scNamaDisplay">-</strong>
                                        <span class="text-muted ms-1">(NIK: <code id="scNikDisplay">-</code>)</span>
                                    </div>
                                    <span class="badge bg-info-subtle text-info border border-info-subtle fs-8" id="scSelectedCountBadge">0 dipilih</span>
                                </div>

                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <label class="form-label fs-7 fw-bold mb-0">Daftar Kantor Cabang</label>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-outline-secondary fs-8 py-0 px-2" id="btnScCheckAll">Semua</button>
                                        <button type="button" class="btn btn-outline-secondary fs-8 py-0 px-2" id="btnScResetPrimary">Reset</button>
                                    </div>
                                </div>

                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-white text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="text" class="form-control fs-7" id="scCabangSearchInput" placeholder="Cari kode atau nama cabang...">
                                </div>

                                <div class="d-flex flex-column gap-2 overflow-auto pe-1" id="scCabangList" style="max-height: 300px;">
                                    @foreach ($cabangs ?? [] as $c)
                                        @php
                                            $hasCoords = is_numeric($c->lat) && is_numeric($c->long);
                                        @endphp
                                        <div class="p-2.5 rounded-3 border bg-light sc-cabang-item"
                                             data-kode="{{ $c->kode_cabang }}"
                                             data-search="{{ strtolower($c->kode_cabang . ' ' . $c->nama_cabang) }}">
                                            <div class="d-flex align-items-start justify-content-between gap-2">
                                                <label class="d-flex align-items-start gap-2 flex-grow-1 cursor-pointer mb-0" for="scAksesCabang_{{ $c->kode_cabang }}">
                                                    <input class="form-check-input mt-1 sc-cabang-cb" type="checkbox" name="akses_cabang[]"
                                                           id="scAksesCabang_{{ $c->kode_cabang }}"
                                                           value="{{ $c->kode_cabang }}"
                                                           data-kode="{{ $c->kode_cabang }}"
                                                           data-nama="{{ $c->nama_cabang }}"
                                                           data-alamat="{{ $c->alamat_cabang ?? '' }}"
                                                           data-lat="{{ $c->lat ?? '' }}"
                                                           data-long="{{ $c->long ?? '' }}"
                                                           data-radius="{{ $c->radius_cabang ?? 100 }}">
                                                    <span class="d-flex flex-column">
                                                        <span class="fs-7 fw-semibold text-dark">{{ $c->nama_cabang }}</span>
                                                        <span class="fs-8 text-muted">
                                                            @if ($hasCoords)
                                                                <i class="fa-solid fa-location-dot text-info me-1"></i>{{ number_format((float) $c->lat, 5) }}, {{ number_format((float) $c->long, 5) }} · Radius {{ (int) ($c->radius_cabang ?? 100) }}m
                                                            @else
                                                                <i class="fa-solid fa-triangle-exclamation text-warning me-1"></i>Koordinat belum diatur
                                                            @endif
                                                        </span>
                                                    </span>
                                                </label>
                                                <span class="badge bg-white text-dark border font-monospace fs-8">{{ $c->kode_cabang }}</span>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between pt-1.5 mt-1.5 border-top">
                                                <label class="d-flex align-items-center gap-1 cursor-pointer mb-0 fs-8 text-muted" for="scPrimaryCabang_{{ $c->kode_cabang }}">
                                                    <input class="form-check-input m-0 sc-primary-radio" type="radio" name="kode_cabang"
                                                           id="scPrimaryCabang_{{ $c->kode_cabang }}" value="{{ $c->kode_cabang }}" required>
                                                    <span>Jadikan Cabang Utama</span>
                                                </label>
                                                <span class="badge bg-primary text-white d-none sc-primary-badge" style="font-size: 10px;">Utama</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Live Preview Maps -->
                    <div class="col-12 col-lg-7">
                        <div class="card border rounded-4 shadow-sm h-100">
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-info-subtle text-info rounded-circle p-2"><i class="fa-solid fa-map"></i></span>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">Preview Peta Lokasi Cabang</h6>
                                            <small class="text-muted fs-8">Titik cabang &amp; radius geofence tampil otomatis sesuai checkbox yang dipilih</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-light text-dark border fs-8" id="scMapPointBadge">0 titik aktif</span>
                                </div>
                                <div id="scCabangMap" class="rounded-3 border flex-grow-1" style="min-height: 350px; width: 100%; z-index: 1;"></div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2 fs-8 text-muted">
                                    <span id="scMapStatusText">Centang cabang di sebelah kiri untuk melihat pin lokasi &amp; radiusnya di peta.</span>
                                    <span class="d-flex align-items-center gap-2">
                                        <span><i class="fa-solid fa-circle text-primary me-1"></i>Utama</span>
                                        <span><i class="fa-solid fa-circle text-info me-1"></i>Cabang Akses</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-white px-4 py-3">
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4 shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Akses Cabang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tautkan / Buat User untuk Karyawan (1 User = 1 Karyawan) -->
<div class="modal fade" id="createUserKaryawanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content rounded-4 border-0 shadow-lg overflow-hidden" id="createUserKaryawanForm">
            <div class="modal-header border-bottom bg-white px-4 py-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Tautkan / Buat Akun User</h5>
                        <small class="text-muted">Aturan <strong>1 User = 1 Karyawan</strong></small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="cuNik">
                <input type="hidden" id="cuMode" value="existing">

                <div class="alert alert-light border rounded-3 fs-8 mb-3">
                    <i class="fa-solid fa-id-badge me-1 text-primary"></i>
                    Karyawan: <strong id="cuNamaDisplay">-</strong> (NIK: <code id="cuNikDisplay">-</code>)
                </div>

                <!-- 2 Tabs: Buat User Baru (Default) vs Sambungkan User Ada -->
                <ul class="nav nav-tabs nav-fill mb-3" id="cuLinkTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fs-7 fw-semibold" id="cuTabNewBtn" data-bs-toggle="tab"
                            data-bs-target="#cuTabNew" type="button" role="tab" data-cu-mode="new">
                            <i class="fa-solid fa-user-plus me-1"></i> Buat User Baru
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fs-7 fw-semibold" id="cuTabExistingBtn" data-bs-toggle="tab"
                            data-bs-target="#cuTabExisting" type="button" role="tab" data-cu-mode="existing">
                            <i class="fa-solid fa-link me-1"></i> Sambungkan User Ada
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="cuLinkTabsContent">
                    <!-- Tab 1: Sambungkan ke User yang Sudah Ada (Typing Search) -->
                    <div class="tab-pane fade" id="cuTabExisting" role="tabpanel">
                        <input type="hidden" name="id_user" id="cuExistingUserId" value="" disabled>
                        <div class="mb-2 position-relative">
                            <label class="form-label fs-7 fw-bold">Cari &amp; Pilih User Existing <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" class="form-control fs-7" id="cuExistingUserSearch"
                                       placeholder="Ketik nama, username, atau email user..." autocomplete="off" disabled>
                                <button type="button" class="btn btn-outline-secondary d-none" id="btnClearSelectedUser" title="Hapus pilihan">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <div id="cuSelectedUserPreview" class="mt-2 d-none">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fs-8">
                                    <i class="fa-solid fa-user-check me-1"></i>
                                    <span id="cuSelectedUserLabel">-</span>
                                </span>
                            </div>
                            <div class="list-group mt-2 shadow-sm border rounded-3 overflow-auto d-none" id="cuExistingUserList" style="max-height: 200px;"></div>
                            <small class="text-muted fs-8 d-block mt-1">Rekomendasi user muncul saat Anda mengetik nama, username, atau email.</small>
                        </div>
                    </div>

                    <!-- Tab 2: Buat User Baru (Default Tab & Default Role: karyawan) -->
                    <div class="tab-pane fade show active" id="cuTabNew" role="tabpanel">
                        <div class="alert alert-info-subtle bg-light border rounded-3 fs-8 mb-3 py-2 px-3 text-muted">
                            <i class="fa-solid fa-wand-magic-sparkles text-primary me-1"></i>
                            Default otomatis: <code>username = NIK</code>, <code>password = NIK</code>, <code>email = NIK@sdn.id</code>, role <code>karyawan</code>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fs-7 fw-bold">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm fs-7" name="username" id="cuUsername" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fs-7 fw-bold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control form-control-sm fs-7" name="email" id="cuEmail" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fs-7 fw-bold">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control form-control-sm fs-7" name="password" id="cuPassword" minlength="3" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fs-7 fw-bold">Role Aplikasi (Default: <code>karyawan</code>)</label>
                            <select class="form-select form-select-sm fs-7" name="role" id="cuRole">
                                @php
                                    $hasKaryawanRole = collect($roles ?? [])->contains(fn ($r) => strtolower($r->name) === 'karyawan');
                                @endphp
                                @if (!$hasKaryawanRole)
                                    <option value="karyawan" selected>karyawan (Default)</option>
                                @endif
                                @foreach ($roles ?? [] as $r)
                                    <option value="{{ $r->name }}" {{ strtolower($r->name) === 'karyawan' ? 'selected' : '' }}>
                                        {{ $r->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-white px-4 py-3">
                <button type="button" class="btn btn-light border btn-sm rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4 shadow-sm" id="btnSubmitLinkUser">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Tautan User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('master.karyawan.async') }}";
    const storeUrl = "{{ route('master.karyawan.store') }}";
    const updateBaseUrl = "{{ url('/master/api-data/karyawan') }}";
    const $container = $('#karyawanTableContainer');

    let availableUnlinkedUsers = @json($users ?? []);

    function syncUnlinkedUsersDropdown() {
        const raw = document.getElementById('unlinkedUsersPayload')?.textContent;
        if (!raw) return;
        try {
            const users = JSON.parse(raw);
            if (Array.isArray(users)) {
                availableUnlinkedUsers = users;
            }
        } catch (e) {}
    }

    function renderUserSuggestions(keyword = '') {
        const q = String(keyword || '').trim().toLowerCase();
        const $list = $('#cuExistingUserList');
        $list.empty();

        if (!q) {
            $list.addClass('d-none');
            return;
        }

        const matches = availableUnlinkedUsers.filter((u) => {
            return (u.name && u.name.toLowerCase().includes(q))
                || (u.username && u.username.toLowerCase().includes(q))
                || (u.email && u.email.toLowerCase().includes(q));
        }).slice(0, 20);

        if (matches.length === 0) {
            $list.append('<div class="list-group-item text-muted fs-8 py-2">Tidak ada user yang cocok atau semua user sudah terhubung.</div>');
        } else {
            matches.forEach((u) => {
                const sub = [u.username ? `@${u.username}` : '', u.email || ''].filter(Boolean).join(' • ');
                const $item = $('<button type="button" class="list-group-item list-group-item-action py-2 px-3 cu-user-option"></button>')
                    .data('user', u)
                    .append($('<div class="fw-semibold fs-7 text-dark"></div>').text(u.name))
                    .append($('<div class="text-muted fs-8"></div>').text(sub));
                $list.append($item);
            });
        }
        $list.removeClass('d-none');
    }

    function clearSelectedExistingUser() {
        $('#cuExistingUserId').val('');
        $('#cuExistingUserSearch').val('');
        $('#cuSelectedUserPreview').addClass('d-none');
        $('#btnClearSelectedUser').addClass('d-none');
    }

    function loadTable(page = 1) {
        AppApi.loadHtml(asyncUrl, {
            search: $('#filterSearch').val(),
            kode_cabang: $('#filterCabang').val(),
            kode_dept: $('#filterDept').val(),
            kode_jabatan: $('#filterJabatan').val(),
            per_page: $('#filterPerPage').val(),
            page: page
        }, $container, {
            onSuccess: function () {
                syncUnlinkedUsersDropdown();
            }
        });
    }

    $('#filterKaryawanForm').on('submit', function (e) { e.preventDefault(); loadTable(1); });
    $('#btnResetFilter').on('click', function () {
        $('#filterSearch').val(''); $('#filterCabang').val(''); $('#filterDept').val(''); $('#filterJabatan').val(''); $('#filterPerPage').val('10');
        loadTable(1);
    });
    $(document).on('click', '#karyawanTableContainer .pagination a', function (e) {
        e.preventDefault();
        const url = new URL($(this).attr('href'), window.location.origin);
        loadTable(url.searchParams.get('page') || 1);
    });

    function syncPrimaryCabangCheckbox() {
        const primaryKode = $('input[name="kode_cabang"]:checked').val();
        $('.f-primary-cabang-badge').addClass('d-none');
        $('.f-akses-cabang-card').removeClass('border-primary bg-white').addClass('bg-light');
        if (primaryKode) {
            $(`.f-akses-cabang-cb[value="${primaryKode}"]`).prop('checked', true);
            const primaryCard = $(`.f-akses-cabang-card[data-kode="${primaryKode}"]`);
            primaryCard.removeClass('bg-light').addClass('border-primary bg-white');
            primaryCard.find('.f-primary-cabang-badge').removeClass('d-none');
        }
    }

    $(document).on('change', '.f-kode-cabang-radio', syncPrimaryCabangCheckbox);
    $(document).on('change', '.f-akses-cabang-cb', function() {
        const kode = $(this).val();
        const checked = $(this).is(':checked');
        const currentPrimary = $('input[name="kode_cabang"]:checked').val();

        if (checked && !currentPrimary) {
            $(`input[name="kode_cabang"][value="${kode}"]`).prop('checked', true);
        } else if (!checked && currentPrimary === kode) {
            const nextChecked = $('.f-akses-cabang-cb:checked').first().val();
            if (nextChecked) {
                $(`input[name="kode_cabang"][value="${nextChecked}"]`).prop('checked', true);
            } else {
                $('input[name="kode_cabang"]').prop('checked', false);
            }
        }
        syncPrimaryCabangCheckbox();
    });

    $('#btnAddKaryawan').on('click', function () {
        $('#karyawanEditMode').val('create');
        $('#karyawanModalTitle').text('Tambah Karyawan');
        $('#karyawanModalSubtitle').text('Lengkapi identitas personal, penempatan cabang/dept/jabatan, dan akses multi-cabang');
        $('#karyawanForm')[0].reset();
        $('#fNik').prop('readonly', false);
        $('#btnFillDummyKaryawan').removeClass('d-none');
        syncPrimaryCabangCheckbox();
    });

    $('#btnFillDummyKaryawan').on('click', function () {
        const randNum = Math.floor(10000 + Math.random() * 89999);
        const samples = [
            { nama: 'Budi Santoso', jk: 'L', kota: 'Bandung', alamat: 'Jl. Soekarno Hatta No. 45, Bandung' },
            { nama: 'Siti Rahmawati', jk: 'P', kota: 'Jakarta', alamat: 'Jl. Kemang Raya No. 18, Jakarta Selatan' },
            { nama: 'Andi Wijaya', jk: 'L', kota: 'Surabaya', alamat: 'Jl. Dharmahusada No. 102, Surabaya' },
            { nama: 'Dewi Lestari', jk: 'P', kota: 'Yogyakarta', alamat: 'Jl. Kaliurang KM 6, Sleman, Yogyakarta' },
            { nama: 'Rizky Pratama', jk: 'L', kota: 'Semarang', alamat: 'Jl. Pandanaran No. 77, Semarang' },
        ];
        const pick = samples[Math.floor(Math.random() * samples.length)];
        const pickOption = (sel) => {
            const opts = $(`${sel} option`).filter((_, o) => $(o).val() !== '');
            if (opts.length > 0) {
                const chosen = opts.eq(Math.floor(Math.random() * opts.length)).val();
                $(sel).val(chosen);
            }
        };

        $('#fNik').val(`2026${randNum}`);
        $('#fNoKtp').val(`320101${Math.floor(1000000000 + Math.random() * 8999999999)}`);
        $('#fNamaKaryawan').val(pick.nama);
        $('#fJenisKelamin').val(pick.jk);
        $('#fTempatLahir').val(pick.kota);
        $('#fTanggalLahir').val('1996-05-14');
        const radios = $('.f-kode-cabang-radio');
        if (radios.length > 0) {
            radios.eq(Math.floor(Math.random() * radios.length)).prop('checked', true);
        }
        syncPrimaryCabangCheckbox();
        pickOption('#fKodeDept');
        pickOption('#fKodeJabatan');
        $('#fStatusKaryawan').val('T');
        $('#fTanggalMasuk').val('2025-01-15');
        $('#fStatusAktif').val('1');
        $('#fNoHp').val(`+62 812-${Math.floor(1000 + Math.random() * 8999)}-${Math.floor(1000 + Math.random() * 8999)}`);
        $('#fAlamat').val(pick.alamat);

        if (typeof window.showAppToast === 'function') {
            window.showAppToast('Form karyawan diisi dengan data dummy.', 'info');
        }
    });

    $container.on('click', '.btn-edit-karyawan', function () {
        const d = $(this).data();
        $('#karyawanEditMode').val('edit');
        $('#karyawanModalTitle').text('Edit Karyawan');
        $('#karyawanModalSubtitle').text(`Perbarui data karyawan NIK ${d.nik}`);
        $('#btnFillDummyKaryawan').addClass('d-none');
        $('#fNik').val(d.nik).prop('readonly', true);
        $('#fNoBpjs').val(d.bpjs || '');
        $('#fNoKtp').val(d.ktp || '');
        $('#fNamaKaryawan').val(d.nama);
        $('#fTempatLahir').val(d.tempatLahir || '');
        $('#fTanggalLahir').val(d.tglLahir || '');
        $('#fKodeStatusKawin').val(d.statusKawin || '');
        $('#fPendidikanTerakhir').val(d.pendidikan || '');
        $('.f-kode-cabang-radio').prop('checked', false);
        if (d.cabang) {
            $(`.f-kode-cabang-radio[value="${d.cabang}"]`).prop('checked', true);
        }
        $('#fKodeDept').val(d.dept);
        $('#fKodeJabatan').val(d.jabatan);
        $('#fKodeRegion').val(d.region || '');
        $('#fNoHp').val(d.hp || '');
        $('#fJenisKelamin').val(d.jk || 'L');
        $('#fStatusKaryawan').val(d.status || 'T');
        $('#fTanggalMasuk').val(d.tglMasuk || '');
        $('#fStatusAktif').val(String(d.aktif ?? '1'));
        $('#fNikAtasan').val(d.nikAtasan || '');
        $('#fKodeJadwal').val(d.kodeJadwal || '');
        $('#fPin').val(d.pin || '');
        $('#fLockLocation').val(String(d.lockLocation ?? '1'));
        $('#fLockJamKerja').val(String(d.lockJamKerja ?? '1'));
        $('#fTanggalNonaktif').val(d.tglNonaktif || '');
        $('#fTanggalOffGaji').val(d.tglOffGaji || '');
        $('#fAlamat').val(d.alamat || '');
        $('.f-akses-cabang-cb').prop('checked', false);
        const aksesList = Array.isArray(d.aksesCabang) ? d.aksesCabang : [];
        aksesList.forEach((kode) => {
            $(`.f-akses-cabang-cb[value="${kode}"]`).prop('checked', true);
        });
        if (d.cabang) {
            $(`.f-akses-cabang-cb[value="${d.cabang}"]`).prop('checked', true);
        }
        syncPrimaryCabangCheckbox();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('karyawanModal')).show();
    });

    $('#karyawanForm').on('submit', function (e) {
        e.preventDefault();
        const isEdit = $('#karyawanEditMode').val() === 'edit';
        const nik = $('#fNik').val();
        const payload = $(this).serialize();
        const req = isEdit
            ? AppApi.put(`${updateBaseUrl}/${encodeURIComponent(nik)}`, payload)
            : AppApi.post(storeUrl, payload);

        req.then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('karyawanModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-karyawan', function () {
        const nik = $(this).data('nik');
        const nama = $(this).data('nama');
        window.appConfirm(`Hapus data karyawan "${nama}" (${nik})?`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(nik)}`).then(() => loadTable(1));
        });
    });

    function setCuTabMode(mode) {
        $('#cuMode').val(mode);
        const isExisting = mode === 'existing';
        $('#cuExistingUserId').prop('disabled', !isExisting);
        $('#cuExistingUserSearch').prop('disabled', !isExisting);
        $('#cuUsername, #cuEmail, #cuPassword').prop('disabled', isExisting).prop('required', !isExisting);
        $('#cuRole').prop('disabled', isExisting);
    }

    $('#cuLinkTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
        setCuTabMode($(e.target).data('cuMode') || 'existing');
    });

    $('#cuExistingUserSearch').on('input', function () {
        if ($('#cuExistingUserId').val()) {
            $('#cuExistingUserId').val('');
            $('#cuSelectedUserPreview').addClass('d-none');
            $('#btnClearSelectedUser').addClass('d-none');
        }
        renderUserSuggestions($(this).val());
    });

    $(document).on('click', '.cu-user-option', function () {
        const u = $(this).data('user');
        if (!u) return;
        const label = `${u.name} (${u.username || u.email})`;
        $('#cuExistingUserId').val(u.id);
        $('#cuExistingUserSearch').val(label);
        $('#cuSelectedUserLabel').text(label);
        $('#cuSelectedUserPreview').removeClass('d-none');
        $('#btnClearSelectedUser').removeClass('d-none');
        $('#cuExistingUserList').addClass('d-none');
    });

    $('#btnClearSelectedUser').on('click', function () {
        clearSelectedExistingUser();
        $('#cuExistingUserList').addClass('d-none').empty();
        $('#cuExistingUserSearch').focus();
    });

    $container.on('click', '.btn-create-user-karyawan', function () {
        const nik = String($(this).data('nik') || '').trim();
        const nama = $(this).data('nama');
        $('#createUserKaryawanForm')[0].reset();
        clearSelectedExistingUser();
        $('#cuExistingUserList').addClass('d-none').empty();
        $('#cuNik').val(nik);
        $('#cuNikDisplay').text(nik);
        $('#cuNamaDisplay').text(nama);
        $('#cuUsername').val(nik);
        $('#cuEmail').val(`${nik}@sdn.id`);
        $('#cuPassword').val(nik);
        bootstrap.Tab.getOrCreateInstance(document.getElementById('cuTabNewBtn')).show();
        setCuTabMode('new');
        bootstrap.Modal.getOrCreateInstance(document.getElementById('createUserKaryawanModal')).show();
    });

    $('#createUserKaryawanForm').on('submit', function (e) {
        e.preventDefault();
        if ($('#cuMode').val() === 'existing' && !$('#cuExistingUserId').val()) {
            if (typeof window.showAppToast === 'function') {
                window.showAppToast('Pilih user dari daftar hasil pencarian terlebih dahulu.', 'warning');
            }
            $('#cuExistingUserSearch').focus();
            renderUserSuggestions($('#cuExistingUserSearch').val());
            return;
        }
        const nik = $('#cuNik').val();
        AppApi.post(`${updateBaseUrl}/${encodeURIComponent(nik)}/link-user`, $(this).serialize()).then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('createUserKaryawanModal')).hide();
            loadTable(1);
        });
    });

    let scMapInstance = null;
    let scMapLayers = null;
    const SC_DEFAULT_LAT = -6.200000;
    const SC_DEFAULT_LNG = 106.816666;

    function syncSetCabangCards() {
        const primaryKode = String($('#scPrimaryCabang').val() || '');
        $('.sc-cabang-item').each(function () {
            const $item = $(this);
            const kode = String($item.data('kode') || '');
            const isChecked = $item.find('.sc-cabang-cb').is(':checked');
            $item.toggleClass('border-info bg-white shadow-xs', isChecked).toggleClass('bg-light', !isChecked);
            $item.find('.sc-primary-badge').toggleClass('d-none', kode !== primaryKode);
        });
        const totalChecked = $('.sc-cabang-cb:checked').length;
        $('#scSelectedCountBadge').text(`${totalChecked} dipilih`);
    }

    function renderSetCabangMap(focusKode = null) {
        syncSetCabangCards();
        if (!scMapInstance || typeof L === 'undefined') return;

        scMapLayers.clearLayers();
        const primaryKode = String($('#scPrimaryCabang').val() || '');
        const bounds = L.latLngBounds();
        let validCount = 0;
        let focusedMarker = null;

        $('.sc-cabang-cb:checked').each(function () {
            const $cb = $(this);
            const lat = parseFloat($cb.data('lat'));
            const lng = parseFloat($cb.data('long'));
            if (Number.isNaN(lat) || Number.isNaN(lng)) return;

            validCount++;
            const kode = String($cb.data('kode') || '');
            const nama = String($cb.data('nama') || kode);
            const alamat = String($cb.data('alamat') || '-');
            const radius = Math.max(0, parseInt($cb.data('radius') || '100', 10));
            const isPrimary = kode === primaryKode;
            const color = isPrimary ? '#0d6efd' : '#0dcaf0';

            const circle = L.circle([lat, lng], {
                color: color,
                fillColor: color,
                fillOpacity: 0.16,
                weight: 2,
                radius: radius
            }).addTo(scMapLayers);

            const marker = L.marker([lat, lng]).addTo(scMapLayers);
            marker.bindPopup(
                `<div class="fs-8">` +
                `<strong>${nama}</strong> <code>${kode}</code>` +
                (isPrimary ? ` <span class="badge bg-primary ms-1">Utama</span>` : '') +
                `<div class="text-muted mt-1">${alamat}</div>` +
                `<div class="mt-1">Koordinat: <code>${lat.toFixed(6)}, ${lng.toFixed(6)}</code> · Radius: <strong>${radius}m</strong></div>` +
                `</div>`
            );

            bounds.extend([lat, lng]);
            if (circle.getBounds) bounds.extend(circle.getBounds());
            if (focusKode && kode === focusKode) {
                focusedMarker = marker;
            }
        });

        $('#scMapPointBadge').text(`${validCount} titik aktif`);

        if (validCount > 0 && bounds.isValid()) {
            scMapInstance.fitBounds(bounds, { padding: [36, 36], maxZoom: 15 });
            if (focusedMarker) {
                setTimeout(() => focusedMarker.openPopup(), 180);
            }
            $('#scMapStatusText').text(`Menampilkan ${validCount} lokasi cabang terpilih beserta radius geofence.`);
        } else {
            scMapInstance.setView([SC_DEFAULT_LAT, SC_DEFAULT_LNG], 11);
            $('#scMapStatusText').text('Belum ada cabang terpilih yang memiliki koordinat lokasi.');
        }
    }

    document.getElementById('setCabangKaryawanModal').addEventListener('shown.bs.modal', function () {
        if (!scMapInstance && typeof L !== 'undefined') {
            scMapInstance = L.map('scCabangMap').setView([SC_DEFAULT_LAT, SC_DEFAULT_LNG], 11);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(scMapInstance);
            scMapLayers = L.layerGroup().addTo(scMapInstance);
        }
        if (scMapInstance) {
            setTimeout(() => {
                scMapInstance.invalidateSize();
                renderSetCabangMap();
            }, 160);
        }
    });

    $(document).on('change', '.sc-primary-radio', function () {
        const kode = String($(this).val() || '');
        $('#scPrimaryCabang').val(kode);
        if (kode) {
            $(`.sc-cabang-cb[value="${kode}"]`).prop('checked', true);
        }
        renderSetCabangMap(kode || null);
    });

    $(document).on('change', '.sc-cabang-cb', function () {
        const kode = String($(this).val() || '');
        const checked = $(this).is(':checked');
        const currentPrimary = String($('#scPrimaryCabang').val() || '');

        if (checked && !currentPrimary) {
            $('#scPrimaryCabang').val(kode);
            $(`.sc-primary-radio[value="${kode}"]`).prop('checked', true);
        } else if (!checked && currentPrimary === kode) {
            const nextChecked = String($('.sc-cabang-cb:checked').first().val() || '');
            $('#scPrimaryCabang').val(nextChecked);
            if (nextChecked) {
                $(`.sc-primary-radio[value="${nextChecked}"]`).prop('checked', true);
            } else {
                $('.sc-primary-radio').prop('checked', false);
            }
        }
        renderSetCabangMap(checked ? kode : null);
    });

    $('#btnScCheckAll').on('click', function () {
        $('.sc-cabang-cb').prop('checked', true);
        if (!$('#scPrimaryCabang').val()) {
            const firstKode = String($('.sc-cabang-cb:first').val() || '');
            if (firstKode) {
                $('#scPrimaryCabang').val(firstKode);
                $(`.sc-primary-radio[value="${firstKode}"]`).prop('checked', true);
            }
        }
        renderSetCabangMap();
    });

    $('#btnScResetPrimary').on('click', function () {
        const primaryKode = String($('#scPrimaryCabang').val() || '');
        $('.sc-cabang-cb').prop('checked', false);
        if (primaryKode) {
            $(`.sc-cabang-cb[value="${primaryKode}"]`).prop('checked', true);
            $(`.sc-primary-radio[value="${primaryKode}"]`).prop('checked', true);
        }
        renderSetCabangMap(primaryKode || null);
    });

    $container.on('click', '.btn-set-cabang-karyawan', function () {
        const d = $(this).data();
        const primaryKode = String(d.primaryCabang || '');
        $('#scNik').val(d.nik);
        $('#scPrimaryCabang').val(primaryKode);
        $('#scNikDisplay').text(d.nik);
        $('#scNamaDisplay').text(d.nama);
        $('.sc-cabang-cb').prop('checked', false);
        $('.sc-primary-radio').prop('checked', false);
        const list = Array.isArray(d.aksesCabang) ? d.aksesCabang : [];
        list.forEach((kode) => {
            $(`.sc-cabang-cb[value="${kode}"]`).prop('checked', true);
        });
        if (primaryKode) {
            $(`.sc-cabang-cb[value="${primaryKode}"]`).prop('checked', true);
            $(`.sc-primary-radio[value="${primaryKode}"]`).prop('checked', true);
        }
        syncSetCabangCards();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('setCabangKaryawanModal')).show();
    });

    $('#setCabangKaryawanForm').on('submit', function (e) {
        e.preventDefault();
        const nik = $('#scNik').val();
        AppApi.put(`${updateBaseUrl}/${encodeURIComponent(nik)}/cabang`, $(this).serialize()).then(() => {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('setCabangKaryawanModal')).hide();
            loadTable(1);
        });
    });

    $container.on('click', '.btn-delete-user-karyawan', function () {
        const nik = $(this).data('nik');
        const nama = $(this).data('nama');
        const username = $(this).data('username');
        window.appConfirm(`Lepas relasi akun user "${username}" dari karyawan "${nama}"? (Akun User tidak akan terhapus)`).then((ok) => {
            if (!ok) return;
            AppApi.delete(`${updateBaseUrl}/${encodeURIComponent(nik)}/unlink-user`).then(() => loadTable(1));
        });
    });

    // DOM Search untuk daftar cabang pada Modal Karyawan & Modal Set Multi-Cabang
    function filterFormCabangDom() {
        const q = ($('#fCabangSearchInput').val() || '').trim().toLowerCase();
        $('#btnClearFCabangSearch').toggleClass('d-none', q === '');
        let visible = 0;
        $('#fCabangAccessGroup .f-cabang-col').each(function () {
            const hay = String($(this).data('search') || '');
            const match = q === '' || hay.includes(q);
            $(this).toggleClass('d-none', !match);
            if (match) visible++;
        });
        $('#fCabangVisibleCount').text(`${visible} cabang`);
        $('#fCabangSearchEmpty').toggleClass('d-none', visible > 0);
    }

    $('#fCabangSearchInput').on('input', filterFormCabangDom);
    $('#btnClearFCabangSearch').on('click', function () {
        $('#fCabangSearchInput').val('');
        filterFormCabangDom();
    });
    document.getElementById('karyawanModal')?.addEventListener('show.bs.modal', function () {
        $('#fCabangSearchInput').val('');
        filterFormCabangDom();
    });

    $('#scCabangSearchInput').on('input', function () {
        const q = ($(this).val() || '').trim().toLowerCase();
        $('#scCabangList .sc-cabang-item').each(function () {
            const hay = String($(this).data('search') || '');
            $(this).toggleClass('d-none', q !== '' && !hay.includes(q));
        });
    });
    document.getElementById('setCabangKaryawanModal')?.addEventListener('show.bs.modal', function () {
        $('#scCabangSearchInput').val('');
        $('#scCabangList .sc-cabang-item').removeClass('d-none');
    });

    loadTable(1);
});
</script>
@endpush
