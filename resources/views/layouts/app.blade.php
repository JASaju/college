<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    @if(request()->is('login', 'admin', 'admin/*'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('college.name_bn')) | {{ config('college.name_en') }}</title>
    <meta name="description" content="@yield('meta_description', html_entity_decode(trim($__env->yieldContent('title', config('college.name_bn'))), ENT_QUOTES).' — '.config('college.name_bn').', '.config('college.name_en'))">
    <link rel="canonical" href="@yield('canonical_url', rtrim(config('app.url'), '/').request()->getPathInfo())">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('college.name_en') }}">
    <meta property="og:title" content="@yield('title', config('college.name_bn')) | {{ config('college.name_en') }}">
    <meta property="og:description" content="@yield('meta_description', html_entity_decode(trim($__env->yieldContent('title', config('college.name_bn'))), ENT_QUOTES).' — '.config('college.name_bn').', '.config('college.name_en'))">
    <meta property="og:url" content="@yield('canonical_url', rtrim(config('app.url'), '/').request()->getPathInfo())">
    <meta name="twitter:card" content="summary">
    <meta name="theme-color" content="#0f4d3b">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script nonce="{{ $cspNonce }}">document.documentElement.classList.add('js')</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Noto+Serif+Bengali:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}">
    @stack('head')
</head>
<body class="site">
<a class="skip" href="#main">মূল বিষয়বস্তুতে যান</a>
@include('partials.nav')

<main class="site-main" id="main">
    @include('partials.flash')
    @yield('content')
</main>

@include('partials.footer')

@if(\App\Ai\AiConfig::enabled())
    @include('partials.chat')
@endif
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script nonce="{{ $cspNonce }}">
(() => {
    const els = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) { els.forEach(e => e.classList.add('in')); return; }
    const io = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 });
    els.forEach(e => io.observe(e));
})();
</script>
@stack('scripts')
</body>
</html>
