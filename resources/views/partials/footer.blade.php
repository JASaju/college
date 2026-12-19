@php $footPages = \App\Models\Page::where('is_published', true)->whereIn('slug', ['about-us', 'admission-info', 'recognition', 'scholarship'])->get(['slug', 'title']); @endphp
<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div>
                <a class="brand" href="{{ route('home') }}">
                    <span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>
                    <span class="brand-text"><strong>{{ config('college.name_bn') }}</strong><small>{{ config('college.name_en') }}</small></span>
                </a>
                <p>জ্ঞান, নৈতিকতা ও মানবিকতার আলোয় আগামী প্রজন্মকে গড়ে তোলাই আমাদের লক্ষ্য।</p>
            </div>
            <div>
                <h5>দ্রুত লিংক</h5>
                <ul>
                    <li><a href="{{ route('notices.index') }}"><i class="bi bi-chevron-right"></i>নোটিশ বোর্ড</a></li>
                    <li><a href="{{ route('results') }}"><i class="bi bi-chevron-right"></i>পরীক্ষার ফলাফল</a></li>
                    <li><a href="{{ route('gallery') }}"><i class="bi bi-chevron-right"></i>ফটো গ্যালারি</a></li>
                    @foreach($footPages as $fp)
                        <li><a href="{{ route('pages.show', $fp->slug) }}"><i class="bi bi-chevron-right"></i>{{ $fp->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h5>যোগাযোগ</h5>
                <ul>
                    <li><i class="bi bi-geo-alt-fill"></i>{{ config('college.address') ?: config('college.domain') }}</li>
                    @if(config('college.phone'))<li><i class="bi bi-telephone-fill"></i><a href="tel:{{ config('college.phone') }}">{{ config('college.phone') }}</a></li>@endif
                    @if(config('college.email'))<li><i class="bi bi-envelope-fill"></i><a href="mailto:{{ config('college.email') }}">{{ config('college.email') }}</a></li>@endif
                    <li><i class="bi bi-globe2"></i>{{ config('college.domain') }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ \App\Support\Bn::digits(date('Y')) }} {{ config('college.name_bn') }} — সর্বস্বত্ব সংরক্ষিত</span>
            <span>{{ config('college.name_en') }}</span>
        </div>
    </div>
</footer>
