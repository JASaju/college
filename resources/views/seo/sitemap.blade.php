<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach([route('home', absolute: false), route('notices.index', absolute: false), route('gallery', absolute: false), route('results', absolute: false), route('attendance', absolute: false), route('students', absolute: false)] as $location)
        <url><loc>{{ rtrim(config('app.url'), '/').$location }}</loc></url>
    @endforeach
    @foreach($pages as $page)
        <url>
            <loc>{{ rtrim(config('app.url'), '/').route('pages.show', $page->slug, absolute: false) }}</loc>
            @if($page->updated_at)<lastmod>{{ $page->updated_at->toAtomString() }}</lastmod>@endif
        </url>
    @endforeach
    @foreach($notices as $notice)
        <url>
            <loc>{{ rtrim(config('app.url'), '/').route('notices.show', $notice, absolute: false) }}</loc>
            @if($notice->updated_at)<lastmod>{{ $notice->updated_at->toAtomString() }}</lastmod>@endif
        </url>
    @endforeach
</urlset>
