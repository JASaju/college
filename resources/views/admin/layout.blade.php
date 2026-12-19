<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'অ্যাডমিন') | {{ config('college.name_en') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/trix@2.1.8/dist/trix.min.css" rel="stylesheet">
    <link href="{{ asset('css/college-ui.css') }}" rel="stylesheet">
</head>
<body>
@php
    $nav = [
        'admin.dashboard' => ['ড্যাশবোর্ড', 'speedometer2'],
        'admin.notices.index' => ['নোটিশ', 'megaphone'],
        'admin.pages.index' => ['তথ্য পাতা / মেনু', 'file-earmark-text'],
        'admin.members.index' => ['শিক্ষক / কমিটি / কর্মী', 'people'],
        'admin.students.index' => ['শিক্ষার্থী', 'mortarboard'],
        'admin.years.index' => ['শিক্ষাবর্ষ', 'calendar3'],
        'admin.results.index' => ['ফলাফল', 'award'],
        'admin.attendance.index' => ['উপস্থিতি রিপোর্ট', 'clipboard-check'],
        'admin.pictures.index' => ['ফটো গ্যালারি', 'images'],
    ];
@endphp
<div class="admin-layout">
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarTitle">
        <div class="offcanvas-header">
            <a class="admin-brand p-0 border-0" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="admin-brand-copy"><strong id="adminSidebarTitle">{{ config('college.name_bn') }}</strong><small>College administration</small></span>
            </a>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" aria-label="বন্ধ করুন"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column">
            <nav class="admin-nav" aria-label="অ্যাডমিন নেভিগেশন">
                <span class="admin-nav-label">কন্টেন্ট ব্যবস্থাপনা</span>
                @foreach($nav as $route => [$label, $icon])
                    @php($activeRoute = str_replace('.index', '', $route))
                    <a href="{{ route($route) }}" class="{{ request()->routeIs($activeRoute.'*') ? 'active' : '' }}">
                        <i class="bi bi-{{ $icon }}"></i><span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="admin-sidebar-bottom">
                <a class="admin-side-action" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-box-arrow-up-right"></i><span>ওয়েবসাইট দেখুন</span></a>
                <form method="post" action="{{ route('logout') }}">@csrf
                    <button class="admin-side-action" type="submit"><i class="bi bi-box-arrow-left"></i><span>সাইন আউট</span></button>
                </form>
            </div>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="নেভিগেশন খুলুন"><i class="bi bi-list fs-5"></i></button>
                <div class="admin-topbar-title"><small>EMAMA COLLEGE / ADMIN</small><strong>@yield('title', 'অ্যাডমিন ড্যাশবোর্ড')</strong></div>
            </div>
            <div class="admin-topbar-actions">
                <span class="admin-topbar-user"><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></span>
                <a class="btn btn-outline-success btn-sm" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-globe2 me-1"></i><span class="d-none d-sm-inline">ওয়েবসাইট</span></a>
            </div>
        </header>
        <main class="admin-content">
            @include('partials.flash')
            @yield('content')
        </main>
        <footer class="admin-footer"><span>{{ config('college.name_en') }} · প্রশাসনিক প্যানেল</span><span>নিরাপদ কন্টেন্ট ব্যবস্থাপনা</span></footer>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.8/dist/trix.umd.min.js"></script>
<script nonce="{{ $cspNonce }}">
    document.addEventListener('submit', event => {
        const message = event.target.dataset.confirm;
        if (message && !window.confirm(message)) event.preventDefault();
    });

    document.addEventListener('change', event => {
        const input = event.target.closest('[data-upload-input]');
        if (!input) return;

        const preview = input.closest('.upload-control')?.querySelector('[data-upload-preview]');
        if (!preview) return;

        if (input.dataset.previewUrl) URL.revokeObjectURL(input.dataset.previewUrl);
        preview.replaceChildren();

        const file = input.files?.[0];
        if (!file) return;

        if (file.type.startsWith('image/')) {
            const image = document.createElement('img');
            input.dataset.previewUrl = URL.createObjectURL(file);
            image.src = input.dataset.previewUrl;
            image.alt = 'নির্বাচিত ছবির প্রিভিউ';
            image.className = 'upload-preview-image';
            preview.append(image);
        } else {
            const icon = document.createElement('span');
            icon.className = 'upload-file-icon';
            const symbol = document.createElement('i');
            symbol.className = 'bi bi-file-earmark-pdf';
            icon.append(symbol);
            preview.append(icon);
        }

        const name = document.createElement('span');
        name.className = 'upload-file-name';
        name.textContent = file.name;
        const size = document.createElement('small');
        size.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
        preview.append(name, size);
    });
</script>
@stack('scripts')
</body>
</html>
