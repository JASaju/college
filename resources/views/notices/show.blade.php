@extends('layouts.app')
@section('title', $notice->title)

@section('content')
@include('partials.page-header', ['title' => $notice->title, 'crumb' => 'নোটিশ'])
<div class="wrap content-wrap">
    <article class="article">
        <div class="meta-row">
            <span><i class="bi bi-calendar-event"></i>{{ \App\Support\Bn::date($notice->notice_date) }}</span>
            @if($notice->fileUrl())<span><i class="bi bi-paperclip"></i>সংযুক্তি: {{ $notice->fileType() }}</span>@endif
        </div>
        @if($notice->body)<div class="body" style="white-space:pre-line">{{ $notice->body }}</div>@endif

        @if($notice->fileUrl())
            <div class="file-card">
                <span class="file-ico"><i class="bi bi-file-earmark-{{ $notice->fileExtension() === 'pdf' ? 'pdf' : 'text' }}-fill"></i></span>
                <div><b>নোটিশের সংযুক্ত ফাইল</b><small>{{ $notice->fileType() }}</small></div>
                <a class="btn-site" href="{{ $notice->fileUrl() }}" target="_blank" rel="noopener" download><i class="bi bi-download"></i> ডাউনলোড</a>
            </div>
            @if($notice->fileExtension() === 'pdf')
                <iframe class="pdf-frame" src="{{ $notice->fileUrl() }}" title="{{ $notice->title }}"></iframe>
            @elseif(in_array($notice->fileExtension(), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                <img src="{{ $notice->fileUrl() }}" class="img-fluid rounded-4" alt="{{ $notice->title }}">
            @endif
        @endif

        <div class="mt-4"><a class="btn-site btn-line" href="{{ route('notices.index') }}"><i class="bi bi-arrow-left"></i> সব নোটিশ</a></div>
    </article>
</div>
@endsection
