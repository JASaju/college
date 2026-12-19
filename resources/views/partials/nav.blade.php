@php
    $menuPages = \App\Models\Page::where('is_published', true)->orderBy('sort_order')->get(['slug', 'title', 'menu'])->groupBy('menu');
    $currentPage = request()->route('page');
    $activePageMenu = $currentPage instanceof \App\Models\Page ? $currentPage->menu : null;
    $tickerNotices = \App\Models\Notice::orderByDesc('notice_date')->orderByDesc('id')->limit(6)->get(['id', 'title']);
@endphp
<div class="topbar">
    <div class="wrap">
        <span><i class="bi bi-geo-alt-fill"></i>{{ config('college.address') ?: config('college.domain') }}</span>
        <div class="topbar-links">
            @if(config('college.phone'))<a href="tel:{{ config('college.phone') }}"><i class="bi bi-telephone-fill"></i>{{ config('college.phone') }}</a>@endif
            @if(config('college.email'))<a href="mailto:{{ config('college.email') }}" class="d-none d-sm-inline"><i class="bi bi-envelope-fill"></i>{{ config('college.email') }}</a>@endif
            @auth
                <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>অ্যাডমিন</a>
            @else
                <a href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i>সাইন ইন</a>
            @endauth
        </div>
    </div>
</div>

<header class="masthead">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}">
            @if(file_exists(public_path('logo.png')))
                <img src="{{ asset('logo.png') }}" width="62" height="62" alt="">
            @else
                <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
            @endif
            <span class="brand-text"><strong>{{ config('college.name_bn') }}</strong><small>{{ config('college.name_en') }}</small></span>
        </a>
        <a class="btn-site d-none d-md-inline-flex" href="{{ route('notices.index') }}"><i class="bi bi-megaphone-fill"></i> নোটিশ বোর্ড</a>
    </div>
</header>

<div class="mainnav">
    <nav class="navbar navbar-expand-lg">
        <div class="wrap">
            <button class="nav-toggle d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="মেনু খুলুন">
                <i class="bi bi-list fs-3"></i> মেনু
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i> প্রথম পাতা</a></li>
                    @foreach(config('college.menus') as $key => $label)
                        @continue(! isset($menuPages[$key]) && $key !== 'about')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ $activePageMenu === $key || ($key === 'about' && request()->routeIs('members')) ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ $label }}</a>
                            <ul class="dropdown-menu">
                                @foreach($menuPages[$key] ?? [] as $p)
                                    <li><a class="dropdown-item" href="{{ route('pages.show', $p->slug) }}">{{ $p->title }}</a></li>
                                @endforeach
                                @if($key === 'about')
                                    <li><hr class="dropdown-divider"></li>
                                    @foreach(config('college.members') as $cat => $catLabel)
                                        <li><a class="dropdown-item" href="{{ route('members', $cat) }}">{{ $catLabel }}</a></li>
                                    @endforeach
                                @endif
                            </ul>
                        </li>
                    @endforeach
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('notices.*') ? 'active' : '' }}" href="{{ route('notices.index') }}">নোটিশ</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('results') ? 'active' : '' }}" href="{{ route('results') }}">ফলাফল</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('attendance') ? 'active' : '' }}" href="{{ route('attendance') }}">উপস্থিতি</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('students') ? 'active' : '' }}" href="{{ route('students') }}">শিক্ষার্থী তথ্য</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">ফটো গ্যালারি</a></li>
                </ul>
            </div>
        </div>
    </nav>
</div>

@if(request()->routeIs('home') && $tickerNotices->isNotEmpty())
<div class="ticker">
    <div class="wrap">
        <span class="ticker-label"><i class="bi bi-broadcast"></i> সর্বশেষ</span>
        <div class="ticker-track"><div class="ticker-inner">
            @foreach($tickerNotices as $tn)<a href="{{ route('notices.show', $tn->id) }}">{{ $tn->title }}</a>@endforeach
        </div></div>
    </div>
</div>
@endif
