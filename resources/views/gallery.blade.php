@extends('layouts.app')
@section('title', 'ফটো গ্যালারি')

@section('content')
@include('partials.page-header', ['title' => 'ফটো গ্যালারি'])
<div class="wrap content-wrap">
    @auth
        <div class="mb-4 text-end"><a class="btn-site" href="{{ route('admin.pictures.create') }}"><i class="bi bi-plus-lg"></i> ছবি যুক্ত করুন</a></div>
    @endauth
    @if($pictures->isEmpty())
        <div class="panel"><div class="empty"><i class="bi bi-images"></i>কোনো ছবি নেই।</div></div>
    @else
        <div class="gal">
            @foreach($pictures as $p)
                <button type="button" class="shot reveal" data-lb="{{ $p->url() }}" data-cap="{{ $p->title }}">
                    <img src="{{ asset('storage/' . ltrim($p->image_path, '/')) }}" alt="{{ $p->title }}" loading="lazy">
                    <span class="cap">{{ $p->title }}</span>
                </button>
            @endforeach
        </div>
        <div class="mt-5">{{ $pictures->links() }}</div>
    @endif
</div>
@include('partials.lightbox')
@endsection
