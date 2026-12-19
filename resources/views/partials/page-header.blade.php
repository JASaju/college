<section class="page-hero">
    <div class="wrap">
        <nav class="crumbs" aria-label="breadcrumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door-fill"></i> প্রথম পাতা</a>
            @isset($crumb)<i class="bi bi-chevron-right"></i><span>{{ $crumb }}</span>@endisset
            <i class="bi bi-chevron-right"></i><span>{{ $title }}</span>
        </nav>
        <h1>{{ $title }}</h1>
        @isset($actions)<div class="page-actions">{{ $actions }}</div>@endisset
    </div>
</section>
