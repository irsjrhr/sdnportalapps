@extends('layouts.app')

@php
    $pageTitle = 'Account Security - Settings - Syncboard';
    $currentPage = 'setting-account-security';
    $currentModule = 'setting';
@endphp

@section('content')
    <!-- Page Header -->
    <section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-danger">
                <i class="fa-solid fa-user-shield fs-4"></i>
            </div>
            <div>
                <h1 class="project-title h3 fw-extrabold mb-0">Account Security</h1>
                <span class="text-muted fs-7">Kelola kata sandi akun dan pantau riwayat aktivitas login Anda</span>
            </div>
        </div>

        <div class="project-actions-area d-flex align-items-center gap-2">
            @can('setting.account.view')
                <a href="{{ route('setting.account') }}" class="btn btn-outline-secondary btn-sm fs-7 rounded-3 px-3">
                    <i class="fa-regular fa-id-badge me-1"></i> View Account Info
                </a>
            @endcan
        </div>
    </section>

    <!-- Content Area (Async Loaded) -->
    <div class="view-wrapper flex-grow-1 p-4" id="accountSecurityAsyncContainer">
        <div class="card shadow-sm border rounded-4 bg-white p-5 text-center text-muted">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            Memuat data keamanan akun...
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('setting.account-security.async') }}";
    const updatePasswordUrl = "{{ route('setting.account-security.password') }}";
    const $container = $('#accountSecurityAsyncContainer');

    function loadSecurityData() {
        AppApi.loadHtml(asyncUrl, {}, $container);
    }

    function evaluatePasswordStrength(pw) {
        let score = 0;
        if (pw.length >= 8) score += 25;
        if (/[a-z]/.test(pw) && /[A-Z]/.test(pw)) score += 25;
        if (/\d/.test(pw)) score += 25;
        if (/[^A-Za-z0-9]/.test(pw)) score += 25;

        const $bar = $container.find('#pwStrengthBar');
        const $txt = $container.find('#pwStrengthText');
        if (!pw) {
            $bar.css('width', '0%').removeClass('bg-danger bg-warning bg-info bg-success');
            $txt.text('Masukkan password baru untuk melihat kekuatan kata sandi.').removeClass('text-danger text-warning text-info text-success').addClass('text-muted');
            return;
        }

        $bar.css('width', `${score}%`).removeClass('bg-danger bg-warning bg-info bg-success');
        $txt.removeClass('text-muted text-danger text-warning text-info text-success');

        if (score <= 25) {
            $bar.addClass('bg-danger');
            $txt.addClass('text-danger').text('Kekuatan Kata Sandi: Lemah');
        } else if (score <= 50) {
            $bar.addClass('bg-warning');
            $txt.addClass('text-warning').text('Kekuatan Kata Sandi: Sedang');
        } else if (score <= 75) {
            $bar.addClass('bg-info');
            $txt.addClass('text-info').text('Kekuatan Kata Sandi: Baik');
        } else {
            $bar.addClass('bg-success');
            $txt.addClass('text-success').text('Kekuatan Kata Sandi: Kuat');
        }
    }

    $container.on('click', '.btn-toggle-pw', function () {
        const targetId = $(this).data('target');
        const $input = $container.find(targetId);
        const isPassword = $input.attr('type') === 'password';
        $input.attr('type', isPassword ? 'text' : 'password');
        $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    $container.on('input', '#newPasswordInput', function () {
        evaluatePasswordStrength($(this).val());
    });

    $container.on('submit', '#passwordSecurityForm', function (e) {
        e.preventDefault();
        const curr = $container.find('#currPasswordInput').val();
        const newPw = $container.find('#newPasswordInput').val();
        const confPw = $container.find('#confirmPasswordInput').val();

        if (newPw.length < 8) {
            if (typeof window.showAppToast === 'function') window.showAppToast('Password baru minimal harus 8 karakter.', 'warning');
            return;
        }
        if (newPw !== confPw) {
            if (typeof window.showAppToast === 'function') window.showAppToast('Konfirmasi password baru tidak cocok.', 'warning');
            return;
        }

        AppApi.put(updatePasswordUrl, {
            current_password: curr,
            password: newPw,
            password_confirmation: confPw,
        }).then(function () {
            loadSecurityData();
        });
    });

    loadSecurityData();
});
</script>
@endpush
