@extends('layouts.app')

@section('title', config('college.name_bn'))
@section('meta_description', config('college.name_bn').' — '.config('college.name_en').'. নোটিশ, ফলাফল, উপস্থিতি ও প্রাতিষ্ঠানিক তথ্য।')

@section('content')
{{-- ============ Hero ============ --}}
<section class="hero" aria-labelledby="welcome">
    @if($slides->isNotEmpty())
        <div id="heroSlides" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
            <div class="carousel-inner">
                @foreach($slides as $slide)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ $slide->url() }}" alt="{{ $slide->title }}" fetchpriority="{{ $loop->first ? 'high' : 'auto' }}">
                    </div>
                @endforeach
            </div>
            @if($slides->count() > 1)
                <div class="carousel-indicators">
                    @foreach($slides as $slide)
                        <button type="button" data-bs-target="#heroSlides" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}" aria-label="স্লাইড {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
        @php $cap = $slides->first(); @endphp
        <div class="hero-caption" id="heroCap"><small>ক্যাম্পাস</small><span id="heroCapText">{{ $cap->title }}</span></div>
    @else
        <div class="hero-pattern"></div>
    @endif
    <div class="wrap">
        <div class="hero-inner">
            <span class="eyebrow"><i class="bi bi-stars"></i> স্বাগতম</span>
            <h1 id="welcome">{{ config('college.name_bn') }}<br><em>আলোকিত আগামীর ঠিকানা</em></h1>
            <p class="lead">নোটিশ, ফলাফল, উপস্থিতি এবং প্রয়োজনীয় সব তথ্য এক জায়গায় — সহজে, দ্রুত ও নির্ভরযোগ্যভাবে।</p>
            <div class="hero-actions">
                <a class="btn-site btn-gold" href="{{ route('notices.index') }}"><i class="bi bi-megaphone-fill"></i> নোটিশ দেখুন</a>
                <a class="btn-site btn-ghost" href="{{ route('results') }}"><i class="bi bi-award"></i> ফলাফল</a>
                <a class="btn-site btn-ghost" href="{{ route('pages.show', 'admission-info') }}"><i class="bi bi-pencil-square"></i> ভর্তি তথ্য</a>
            </div>
        </div>
    </div>
</section>

{{-- ============ Stats ============ --}}
<section class="stats">
    <div class="wrap">
        <div class="stats-grid reveal">
            <div class="stat"><span class="stat-ico"><i class="bi bi-mortarboard-fill"></i></span><div><b>{{ \App\Support\Bn::digits($stats['students']) }}</b><span>শিক্ষার্থী</span></div></div>
            <div class="stat"><span class="stat-ico"><i class="bi bi-person-workspace"></i></span><div><b>{{ \App\Support\Bn::digits($stats['teachers']) }}</b><span>শিক্ষক-শিক্ষিকা</span></div></div>
            <div class="stat"><span class="stat-ico"><i class="bi bi-people-fill"></i></span><div><b>{{ \App\Support\Bn::digits($stats['staff']) }}</b><span>কর্মকর্তা-কর্মচারী</span></div></div>
            <div class="stat"><span class="stat-ico"><i class="bi bi-megaphone-fill"></i></span><div><b>{{ \App\Support\Bn::digits($stats['notices']) }}</b><span>প্রকাশিত নোটিশ</span></div></div>
        </div>
    </div>
</section>

{{-- ============ Quick links ============ --}}
<section class="section">
    <div class="wrap">
        <div class="quick reveal">
            <a class="qcard" href="{{ route('notices.index') }}"><span class="qicon"><i class="bi bi-megaphone"></i></span><h3>নোটিশ বোর্ড</h3><p>সর্বশেষ ঘোষণা ও বিজ্ঞপ্তি</p></a>
            <a class="qcard" href="{{ route('results') }}"><span class="qicon"><i class="bi bi-award"></i></span><h3>পরীক্ষার ফলাফল</h3><p>শিক্ষাবর্ষ ও পরীক্ষা অনুযায়ী</p></a>
            <a class="qcard" href="{{ route('attendance') }}"><span class="qicon"><i class="bi bi-calendar2-check"></i></span><h3>উপস্থিতি রিপোর্ট</h3><p>দৈনিক উপস্থিতির প্রতিবেদন</p></a>
            <a class="qcard" href="{{ route('students') }}"><span class="qicon"><i class="bi bi-bar-chart-line"></i></span><h3>শিক্ষার্থী তথ্য</h3><p>শ্রেণি, বিভাগ ও লিঙ্গভিত্তিক পরিসংখ্যান</p></a>
        </div>
    </div>
</section>

{{-- ============ Notices + Leadership ============ --}}
<section class="section section-alt">
    <div class="wrap">
        <div class="sec-head reveal">
            <div><span class="sec-kicker">সাম্প্রতিক আপডেট</span><h2>নোটিশ ও নেতৃত্ব</h2></div>
        </div>
        <div class="split">
            <div class="panel reveal">
                <div class="panel-head"><h3><i class="bi bi-megaphone-fill"></i> নোটিশ বোর্ড</h3><a class="more-link" href="{{ route('notices.index') }}">সব নোটিশ <i class="bi bi-arrow-right"></i></a></div>
                @forelse($notices as $notice)
                    <a class="notice-row" href="{{ route('notices.show', $notice) }}">
                        <time class="date-chip" datetime="{{ $notice->notice_date?->format('Y-m-d') }}">
                            {{ \App\Support\Bn::digits($notice->notice_date?->format('d')) }}
                            <small>{{ \App\Support\Bn::digits($notice->notice_date?->format('m/Y')) }}</small>
                        </time>
                        <div>
                            <h4>{{ $notice->title }}@if($notice->fileUrl())<span class="badge-file"><i class="bi bi-paperclip"></i>{{ $notice->fileType() }}</span>@endif</h4>
                            @if($notice->body)<p>{{ \Illuminate\Support\Str::limit(strip_tags($notice->body), 110) }}</p>@endif
                        </div>
                        <i class="bi bi-arrow-right-circle go" aria-hidden="true"></i>
                    </a>
                @empty
                    <div class="empty"><i class="bi bi-inbox"></i>এই মুহূর্তে কোনো নোটিশ নেই।</div>
                @endforelse
            </div>

            <div class="reveal" style="display:grid;gap:22px">
                <div class="panel">
                    <div class="panel-head"><h3><i class="bi bi-person-badge-fill"></i> নেতৃত্ব</h3></div>
                    @foreach([['সভাপতি', $chairman], ['অধ্যক্ষ', $principal]] as [$label, $member])
                        @if($member)
                            <div class="leader">
                                @if($member->photoUrl())
                                    <img class="avatar" src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" loading="lazy">
                                @else
                                    <span class="avatar"><i class="bi bi-person-fill"></i></span>
                                @endif
                                <div><small>{{ $label }}</small><strong>{{ $member->name }}</strong><span>{{ $member->designation }}</span></div>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="panel">
                    <div class="panel-head"><h3><i class="bi bi-link-45deg"></i> গুরুত্বপূর্ণ লিংক</h3></div>
                    <div class="ext-links">
                        <a href="https://www.moedu.gov.bd/" target="_blank" rel="noopener noreferrer">শিক্ষা মন্ত্রণালয় <i class="bi bi-box-arrow-up-right"></i></a>
                        <a href="https://www.dshe.gov.bd/" target="_blank" rel="noopener noreferrer">মাধ্যমিক ও উচ্চ শিক্ষা অধিদপ্তর <i class="bi bi-box-arrow-up-right"></i></a>
                        <a href="https://www.banbeis.gov.bd/" target="_blank" rel="noopener noreferrer">ব্যানবেইজ <i class="bi bi-box-arrow-up-right"></i></a>
                        <a href="https://www.nctb.gov.bd/" target="_blank" rel="noopener noreferrer">এনসিটিবি <i class="bi bi-box-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ Gallery ============ --}}
@if($gallery->isNotEmpty())
<section class="section">
    <div class="wrap">
        <div class="sec-head reveal">
            <div><span class="sec-kicker">ক্যাম্পাস জীবন</span><h2>ফটো গ্যালারি</h2></div>
            <a class="more-link" href="{{ route('gallery') }}">সব ছবি <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="gal gal-home reveal">
            @foreach($gallery as $p)
                <button type="button" class="shot" data-lb="{{ $p->url() }}" data-cap="{{ $p->title }}">
                    <img src="{{ $p->url() }}" alt="{{ $p->title }}" loading="lazy">
                    <span class="cap">{{ $p->title }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>
@include('partials.lightbox')
@endif
@endsection

@push('scripts')
@if($slides->count() > 1)
<script nonce="{{ $cspNonce }}">
(() => {
    const caps = @json($slides->pluck('title')->values());
    const el = document.getElementById('heroSlides'), out = document.getElementById('heroCapText');
    if (el && out) el.addEventListener('slide.bs.carousel', e => { out.textContent = caps[e.to] ?? ''; });
})();
</script>
@endif
@endpush
