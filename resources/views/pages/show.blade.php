@extends('layouts.app')
@section('title', $page->title)

@section('content')
@include('partials.page-header', ['title' => $page->title, 'crumb' => config('college.menus.'.$page->menu, 'তথ্য'), 'actions' => auth()->check() ? new \Illuminate\Support\HtmlString('<a class="btn-site btn-ghost" href="'.e(route('admin.pages.edit', $page->id)).'"><i class="bi bi-pencil-square"></i> সম্পাদনা</a>') : null])
<div class="wrap content-wrap">
    <article class="article">
        @if($page->is_file)
            @if($page->fileUrl())
                <div class="file-card">
                    <span class="file-ico"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                    <div><b>{{ $page->title }}</b><small>PDF ডকুমেন্ট</small></div>
                    <a class="btn-site" href="{{ $page->fileUrl() }}" target="_blank" rel="noopener" download><i class="bi bi-download"></i> ডাউনলোড</a>
                </div>
                <iframe class="pdf-frame" src="{{ $page->fileUrl() }}" title="{{ $page->title }}"></iframe>
            @else
                <div class="empty"><i class="bi bi-file-earmark-x"></i>ফাইলটি এখনো আপলোড করা হয়নি।</div>
            @endif
        @else
            <div class="row g-4">
                @if($page->imageUrl())
                    <div class="col-lg-4"><div class="article-img"><img src="{{ $page->imageUrl() }}" alt="{{ $page->title }}"></div></div>
                @endif
                <div class="{{ $page->imageUrl() ? 'col-lg-8' : 'col-12' }}">
                    <div class="body page-body">{!! $safeBody !!}</div>
                    @if($page->fileUrl())
                        <div class="file-card">
                            <span class="file-ico"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                            <div><b>সংযুক্ত ডকুমেন্ট</b><small>PDF</small></div>
                            <a class="btn-site" href="{{ $page->fileUrl() }}" target="_blank" rel="noopener"><i class="bi bi-eye"></i> দেখুন</a>
                        </div>
                        <iframe class="pdf-frame" src="{{ $page->fileUrl() }}" title="{{ $page->title }}"></iframe>
                    @endif
                </div>
            </div>
        @endif
    </article>
</div>
@endsection
