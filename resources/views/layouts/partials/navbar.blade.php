@php
    $moduleLabel = ucfirst($currentModule ?? 'Workspace');
    if (!isset($breadcrumbs) || !is_array($breadcrumbs)) {
        $breadcrumbs = [
            ['title' => $moduleLabel, 'url' => '#'],
        ];
        if (!empty($pageTitle)) {
            $breadcrumbs[] = ['title' => $pageTitle, 'url' => ''];
        }
    }
@endphp

<header class="top-navbar bg-white border-bottom px-4 d-flex align-items-center justify-content-between">
    <div class="navbar-left d-flex align-items-center gap-3">
        <button class="btn btn-light d-lg-none" id="sidebarToggleBtn" aria-label="Toggle Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <nav aria-label="breadcrumb" class="d-none d-lg-block">
            <ol class="breadcrumb mb-0 fs-7">
                @foreach ($breadcrumbs as $index => $bc)
                    @if ($index === count($breadcrumbs) - 1 || empty($bc['url']))
                        <li class="breadcrumb-item active fw-semibold text-dark" aria-current="page">{{ $bc['title'] }}</li>
                    @else
                        <li class="breadcrumb-item"><a href="{{ $bc['url'] }}" class="text-muted text-decoration-none">{{ $bc['title'] }}</a></li>
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>

    <div class="navbar-right d-flex align-items-center gap-3">
        <button class="btn btn-light btn-nav-icon rounded-circle position-relative" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <span class="notification-dot position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger p-1"></span>
        </button>
        <a href="{{ route('workspace.messages') }}" class="btn btn-light btn-nav-icon rounded-circle d-flex align-items-center justify-content-center" title="Messages">
            <i class="fa-regular fa-comment-dots"></i>
        </a>

        @php
            $navUser = auth()->user();
            $navAvatarPath = null;
            try {
                if ($navUser && \Illuminate\Support\Facades\Schema::connection('pqsql-dbsdnprojectmanagement')->hasTable('settings_user_profiles')) {
                    $navAvatarPath = $navUser->profile?->avatar_path;
                }
            } catch (\Throwable $e) {}
            $navAvatarUrl = $navAvatarPath
                ? asset('storage/' . $navAvatarPath)
                : 'https://ui-avatars.com/api/?name=' . urlencode($navUser?->name ?? 'User') . '&background=0d6efd&color=ffffff&bold=true';
        @endphp
        <div class="dropdown">
            <div class="user-profile-menu d-flex align-items-center gap-2 p-1 rounded-pill cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ $navAvatarUrl }}" alt="{{ $navUser?->name ?? 'User' }}" class="avatar-md rounded-circle" style="object-fit: cover;">
                <div class="user-meta d-flex flex-column d-none d-sm-flex">
                    <span class="user-name fw-bold fs-7 lh-1">{{ auth()->user()?->name ?? 'User' }}</span>
                    <span class="user-email text-muted fs-8">{{ auth()->user()?->email ?? '' }}</span>
                </div>
                <i class="fa-solid fa-chevron-down text-muted fs-8 ms-1"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 fs-7 py-1">
                @can('setting.account.view')
                    <li><a class="dropdown-item py-2" href="{{ route('setting.account') }}"><i class="fa-regular fa-user me-2 text-primary"></i> Profile</a></li>
                @endcan
                @can('setting.ui-templating.view')
                    <li><a class="dropdown-item py-2" href="{{ route('setting.ui-templating') }}"><i class="fa-solid fa-palette me-2 text-secondary"></i> UI View Templating</a></li>
                @endcan
                @if (auth()->user()?->can('setting.account.view') || auth()->user()?->can('setting.ui-templating.view'))
                    <li><hr class="dropdown-divider my-1"></li>
                @endif
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 text-danger">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
