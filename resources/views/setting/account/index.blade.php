@extends('layouts.app')

@php
    $pageTitle = 'Account Information - Settings - Syncboard';
    $currentPage = 'setting-account';
    $currentModule = 'setting';
@endphp

@section('content')
    <!-- Page Header -->
    <section class="project-header p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="project-title-area d-flex align-items-center gap-3">
            <div class="project-icon-badge rounded-3 d-flex align-items-center justify-content-center text-white bg-primary">
                <i class="fa-regular fa-id-badge fs-4"></i>
            </div>
            <div>
                <h1 class="project-title h3 fw-extrabold mb-0">Account Information</h1>
                <span class="text-muted fs-7">Kelola profil akun, data kepegawaian (<code>users_karyawan</code>), dan preferensi personal Anda</span>
            </div>
        </div>

        <div class="project-actions-area d-flex align-items-center gap-2">
            @can('setting.account.update')
                <button type="button" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm" id="btnSaveAccountProfile">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                </button>
            @endcan
        </div>
    </section>

    <!-- Content Area (Async Loaded) -->
    <div class="view-wrapper flex-grow-1 p-4" id="accountAsyncContainer">
        <div class="card shadow-sm border rounded-4 bg-white p-5 text-center text-muted">
            <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
            Memuat informasi akun...
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const asyncUrl = "{{ route('setting.account.async') }}";
    const updateUrl = "{{ route('setting.account.update') }}";
    const avatarUploadUrl = "{{ route('setting.account.avatar.upload') }}";
    const avatarRemoveUrl = "{{ route('setting.account.avatar.remove') }}";
    const $container = $('#accountAsyncContainer');

    function loadProfile() {
        AppApi.loadHtml(asyncUrl, {}, $container);
    }

    function collectSkills() {
        const list = [];
        $container.find('.skill-tag-badge').each(function () {
            const val = String($(this).data('skill') || '').trim();
            if (val && !list.includes(val)) list.push(val);
        });
        return list;
    }

    function addSkillTag(raw) {
        const val = String(raw || '').trim();
        if (!val) return;
        if (collectSkills().includes(val)) {
            $container.find('#inputNewSkill').val('');
            return;
        }
        const $badge = $('<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 fs-8 rounded-pill d-inline-flex align-items-center gap-1 skill-tag-badge"></span>')
            .attr('data-skill', val)
            .text(val + ' ')
            .append('<i class="fa-solid fa-xmark cursor-pointer fs-9 btn-remove-skill"></i>');
        $container.find('#skillTagsContainer').append($badge);
        $container.find('#inputNewSkill').val('');
    }

    $container.on('click', '#btnAddSkill', function () {
        addSkillTag($container.find('#inputNewSkill').val());
    });

    $container.on('keypress', '#inputNewSkill', function (e) {
        if (e.which === 13) {
            e.preventDefault();
            addSkillTag($(this).val());
        }
    });

    $container.on('click', '.btn-remove-skill', function () {
        $(this).closest('.skill-tag-badge').remove();
    });

    $container.on('click', '#themeSelector button', function () {
        $container.find('#themeSelector button').removeClass('active');
        $(this).addClass('active');
        $container.find('#inputThemeMode').val($(this).data('theme'));
    });

    $container.on('click', '#btnTriggerAvatarUpload', function () {
        $container.find('#avatarFileInput').click();
    });

    $container.on('change', '#avatarFileInput', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('avatar', file);
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: avatarUploadUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (res && res.data && res.data.avatar_url) {
                    $container.find('#userAvatarPreview').attr('src', res.data.avatar_url);
                    $container.find('#btnRemoveAvatar').removeClass('d-none');
                }
                if (typeof window.showAppToast === 'function') {
                    window.showAppToast(res.message || 'Foto profil berhasil diperbarui.', 'success');
                }
            },
            error: function (xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal mengunggah foto profil.';
                if (typeof window.showAppToast === 'function') {
                    window.showAppToast(msg, 'error');
                }
            }
        });
    });

    $container.on('click', '#btnRemoveAvatar', function () {
        window.appConfirm('Hapus foto profil saat ini?').then(function (ok) {
            if (!ok) return;
            AppApi.delete(avatarRemoveUrl).then(function () {
                loadProfile();
            });
        });
    });

    $('#btnSaveAccountProfile').on('click', function () {
        if (!$container.find('#inputFullName').length) return;
        const payload = {
            name: $container.find('#inputFullName').val(),
            username: $container.find('#inputUsername').val(),
            email: $container.find('#inputEmail').val(),
            no_hp: $container.find('#inputPhone').prop('disabled') ? null : $container.find('#inputPhone').val(),
            alamat: $container.find('#inputAlamat').length ? $container.find('#inputAlamat').val() : null,
            bio: $container.find('#inputBio').val(),
            skills: collectSkills(),
            language: $container.find('#selectLanguage').val(),
            timezone: $container.find('#selectTimezone').val(),
            date_format: $container.find('#selectDateFormat').val(),
            theme_mode: $container.find('#inputThemeMode').val() || 'light',
        };

        AppApi.put(updateUrl, payload).then(function () {
            loadProfile();
        });
    });

    loadProfile();
});
</script>
@endpush
