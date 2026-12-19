@extends('layouts.app')
@section('title', $title)

@section('content')
@include('partials.page-header', ['title' => $title, 'crumb' => 'পরিচিতি'])
<div class="wrap content-wrap">
    <div class="chips mb-4">
        @foreach(config('college.members') as $cat => $label)
            <a class="chip" style="{{ $cat === $category ? 'background:var(--g-700);color:#fff!important' : '' }}" href="{{ route('members', $cat) }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="people">
        @forelse($members as $m)
            <div class="person reveal">
                <div class="person-top">
                    @if($m->photoUrl())
                        <img class="avatar" src="{{ $m->photoUrl() }}" alt="{{ $m->name }}" loading="lazy">
                    @else
                        <span class="avatar"><i class="bi bi-person-fill"></i></span>
                    @endif
                </div>
                <div class="person-body">
                    <h3>{{ $m->name }}</h3>
                    <div class="role">{{ $m->designation }}</div>
                    <div class="info">
                        @if($m->subject)<span><i class="bi bi-book"></i>{{ $category === 'teacher' ? 'বিষয়' : 'পেশা' }}: {{ $m->subject }}</span>@endif
                        @if($m->qualification)<span><i class="bi bi-mortarboard"></i>{{ $m->qualification }}</span>@endif
                        @if($m->phone)<span><i class="bi bi-telephone"></i>{{ $m->phone }}</span>@endif
                        @if($m->email)<span><i class="bi bi-envelope"></i>{{ $m->email }}</span>@endif
                    </div>
                    @if($m->bio)<p class="bio">{{ $m->bio }}</p>@endif
                </div>
            </div>
        @empty
            <div class="panel" style="grid-column:1/-1"><div class="empty"><i class="bi bi-people"></i>তথ্য শীঘ্রই যুক্ত করা হবে।</div></div>
        @endforelse
    </div>
</div>
@endsection
