@extends('admin.layout')
@section('title', 'ড্যাশবোর্ড')

@section('content')
<h1 class="h3 mb-3">স্বাগতম, {{ auth()->user()->name }}</h1>
<div class="row g-3">
    @foreach($stats as $label => $count)
        <div class="col-6 col-lg-3"><div class="card shadow-sm"><div class="card-body">
            <div class="text-muted small">{{ $label }}</div>
            <div class="fs-2 fw-bold">{{ $count }}</div>
        </div></div></div>
    @endforeach
</div>
<div class="alert alert-info mt-4 mb-0">
    <i class="bi bi-stars"></i> নোটিশ লেখার সময় <strong>AI সহকারী</strong> ব্যবহার করে সংক্ষিপ্ত নোট থেকে বাংলা ও ইংরেজি নোটিশ তৈরি করা যায়।
</div>
@endsection
