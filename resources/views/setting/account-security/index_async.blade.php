<div class="row g-4">
    <!-- Left Column: Password Management -->
    <div class="col-12 col-xl-7">
        <div class="card shadow-sm border rounded-4 bg-white p-4 h-100">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                <div>
                    <h2 class="h6 fw-bold mb-1 text-dark">Password Akun</h2>
                    <p class="text-muted fs-7 mb-0">Ubah kata sandi akun <code>{{ $user->username ?: $user->email }}</code> secara berkala agar tetap aman.</p>
                </div>
                <span class="badge bg-light text-muted border fs-8">
                    Update akun: {{ $user->updated_at ? $user->updated_at->format('d M Y H:i') : '-' }}
                </span>
            </div>

            <form id="passwordSecurityForm">
                <div class="mb-3">
                    <label class="form-label fs-7 fw-bold">Password Saat Ini <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="password" class="form-control fs-7 rounded-start-3" id="currPasswordInput" placeholder="Masukkan password saat ini" required>
                        <button class="btn btn-outline-secondary btn-toggle-pw rounded-end-3" type="button" data-target="#currPasswordInput"><i class="fa-regular fa-eye"></i></button>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control fs-7 rounded-start-3" id="newPasswordInput" placeholder="Minimal 8 karakter" minlength="8" required>
                            <button class="btn btn-outline-secondary btn-toggle-pw rounded-end-3" type="button" data-target="#newPasswordInput"><i class="fa-regular fa-eye"></i></button>
                        </div>
                        <div class="mt-2">
                            <div class="progress" style="height: 4px;">
                                <div class="progress-bar" id="pwStrengthBar" style="width: 0%;"></div>
                            </div>
                            <span class="fs-9 text-muted fw-semibold mt-1 d-block" id="pwStrengthText">Masukkan password baru untuk melihat kekuatan kata sandi.</span>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fs-7 fw-bold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control fs-7 rounded-start-3" id="confirmPasswordInput" placeholder="Ulangi password baru" minlength="8" required>
                            <button class="btn btn-outline-secondary btn-toggle-pw rounded-end-3" type="button" data-target="#confirmPasswordInput"><i class="fa-regular fa-eye"></i></button>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-light rounded-3 mb-4 fs-8">
                    <span class="fw-bold text-dark d-block mb-1.5">Ketentuan Kata Sandi yang Baik:</span>
                    <div class="row g-1 text-muted">
                        <div class="col-12 col-sm-6"><i class="fa-solid fa-circle-check text-success me-1"></i> Minimal 8 karakter</div>
                        <div class="col-12 col-sm-6"><i class="fa-solid fa-circle-check text-success me-1"></i> Kombinasi huruf besar &amp; kecil</div>
                        <div class="col-12 col-sm-6"><i class="fa-solid fa-circle-check text-success me-1"></i> Mengandung setidaknya 1 angka</div>
                        <div class="col-12 col-sm-6"><i class="fa-solid fa-circle-check text-success me-1"></i> Mengandung simbol unik (!@#$%)</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <button type="reset" class="btn btn-outline-secondary btn-sm fs-7 rounded-3 px-3">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm fs-7 rounded-3 px-4 shadow-sm" id="btnSubmitNewPassword">
                        <i class="fa-solid fa-key me-1"></i> Simpan Password Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Dynamic Login Activity Log (log_logins) -->
    <div class="col-12 col-xl-5">
        <div class="card shadow-sm border rounded-4 bg-white p-4 h-100 d-flex flex-column">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                <div class="d-flex align-items-center gap-2.5">
                    <span class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                    </span>
                    <div>
                        <h3 class="h6 fw-bold mb-0 text-dark">Riwayat Aktivitas Login</h3>
                        <small class="text-muted fs-8">8 aktivitas autentikasi terakhir akun Anda</small>
                    </div>
                </div>
                <span class="badge bg-light text-dark border fs-8 px-2.5 py-1">{{ ($loginLogs ?? collect())->count() }} aktivitas</span>
            </div>

            <div class="d-flex flex-column gap-2.5 overflow-auto pe-1" style="max-height: 410px;">
                @forelse ($loginLogs ?? [] as $log)
                    @php
                        $statusLower = strtolower((string) $log->status);
                        $eventUpper = strtoupper((string) ($log->event ?: 'LOGIN'));
                        $isLogout = str_contains($eventUpper, 'LOGOUT');
                        $isSuccess = $statusLower === 'success';

                        $badgeClass = $isLogout
                            ? 'bg-secondary-subtle text-secondary border-secondary-subtle'
                            : ($isSuccess ? 'bg-success-subtle text-success border-success-subtle' : 'bg-danger-subtle text-danger border-danger-subtle');

                        $iconBoxClass = $isLogout
                            ? 'bg-secondary-subtle text-secondary'
                            : ($isSuccess ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger');

                        $iconName = $isLogout
                            ? 'fa-arrow-right-from-bracket'
                            : ($isSuccess ? 'fa-right-to-bracket' : 'fa-triangle-exclamation');

                        $ua = (string) ($log->user_agent ?? '');
                        $browser = match (true) {
                            str_contains($ua, 'Edg') => 'Microsoft Edge',
                            str_contains($ua, 'Chrome') => 'Google Chrome',
                            str_contains($ua, 'Firefox') => 'Mozilla Firefox',
                            str_contains($ua, 'Safari') => 'Safari',
                            default => 'Browser Lainnya',
                        };
                        $os = match (true) {
                            str_contains($ua, 'Windows') => 'Windows',
                            str_contains($ua, 'Android') => 'Android',
                            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
                            str_contains($ua, 'Mac') => 'macOS',
                            str_contains($ua, 'Linux') => 'Linux',
                            default => 'Perangkat',
                        };
                        $deviceIcon = in_array($os, ['Android', 'iOS'], true) ? 'fa-mobile-screen' : 'fa-desktop';
                    @endphp
                    <div class="p-3 rounded-3 border bg-light-subtle d-flex align-items-start gap-3">
                        <div class="rounded-3 {{ $iconBoxClass }} d-flex align-items-center justify-content-center flex-shrink-0 mt-0.5" style="width: 36px; height: 36px;">
                            <i class="fa-solid {{ $iconName }} fs-7"></i>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="fw-bold text-dark fs-7">{{ $eventUpper }}</span>
                                    @if ($log->auth_provider)
                                        <span class="badge bg-white text-muted border fs-9">{{ strtoupper($log->auth_provider) }}</span>
                                    @endif
                                </div>
                                <span class="badge border {{ $badgeClass }} fs-9 px-2 py-0.5">
                                    {{ strtoupper((string) ($log->status ?: 'INFO')) }}
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-x-3 gap-y-1 text-muted fs-8">
                                <span>
                                    <i class="fa-regular fa-calendar me-1"></i>
                                    {{ $log->logged_at ? $log->logged_at->format('d M Y, H:i') : '-' }}
                                </span>
                                @if ($log->ip_address)
                                    <span>
                                        <i class="fa-solid fa-network-wired me-1"></i>
                                        <code>{{ $log->ip_address }}</code>
                                    </span>
                                @endif
                            </div>

                            @if ($ua !== '')
                                <div class="text-muted fs-8 mt-1 text-truncate" title="{{ $ua }}">
                                    <i class="fa-solid {{ $deviceIcon }} me-1"></i>{{ $browser }} &bull; {{ $os }}
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 fs-8">
                        <i class="fa-regular fa-clock fs-3 mb-2 d-block text-secondary"></i>
                        Belum ada riwayat aktivitas login yang tercatat.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
