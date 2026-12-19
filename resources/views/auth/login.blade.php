@extends('layouts.app')
@section('title', 'সাইন ইন')

@section('content')
<div class="wrap content-wrap" style="padding-top:60px">
    <div class="login-card">
        <div class="text-center mb-4">
            <span class="brand-mark"><i class="bi bi-shield-lock-fill"></i></span>
            <h1 class="h3 mb-1">অ্যাডমিন সাইন ইন</h1>
            <div class="text-muted">{{ config('college.name_bn') }}</div>
        </div>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold">ইমেইল</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
            <div class="mb-3"><label class="form-label fw-semibold">পাসওয়ার্ড</label>
                <input type="password" name="password" class="form-control" required></div>
            <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="rem"><label class="form-check-label" for="rem">মনে রাখুন</label></div>
            <button class="btn-site w-100 justify-content-center py-3"><i class="bi bi-box-arrow-in-right"></i> সাইন ইন</button>
        </form>
    </div>
</div>
@endsection
