@extends('layouts.app')
@section('title', 'নোটিশ সমূহ')

@section('content')
@include('partials.page-header', ['title' => 'নোটিশ সমূহ'])
<div class="wrap content-wrap">
    @auth
        <div class="mb-4 text-end"><a class="btn-site" href="{{ route('admin.notices.create') }}"><i class="bi bi-plus-lg"></i> নোটিশ যুক্ত করুন</a></div>
    @endauth
    <div class="notice-list">
        @forelse($notices as $n)
            <a class="notice-row reveal" href="{{ route('notices.show', $n) }}">
                <time class="date-chip" datetime="{{ $n->notice_date?->format('Y-m-d') }}">
                    {{ \App\Support\Bn::digits($n->notice_date?->format('d')) }}
                    <small>{{ \App\Support\Bn::digits($n->notice_date?->format('m/Y')) }}</small>
                </time>
                <div>
                    <h4>{{ $n->title }}@if($n->fileUrl())<span class="badge-file"><i class="bi bi-paperclip"></i>{{ $n->fileType() }}</span>@endif</h4>
                    @if($n->body)<p>{{ \Illuminate\Support\Str::limit(strip_tags($n->body), 140) }}</p>@endif
                </div>
                <i class="bi bi-arrow-right-circle go"></i>
            </a>
        @empty
            <div class="panel"><div class="empty"><i class="bi bi-inbox"></i>কোনো নোটিশ পাওয়া যায়নি।</div></div>
        @endforelse
    </div>
    <div class="mt-4">{{ $notices->links() }}</div>
</div>
@endsection
