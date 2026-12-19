@extends('layouts.app')
@section('title', 'পরীক্ষার ফলাফল')

@section('content')
@include('partials.page-header', ['title' => 'পরীক্ষার ফলাফল'])
<div class="wrap content-wrap">
    <form method="get" action="{{ route('results') }}" class="filter">
        <div class="row g-3 align-items-end">
            <div class="col-md-3"><label>শিক্ষাবর্ষ</label>
                <select name="academic_year_id" class="form-select" required>
                    <option value="">নির্বাচন করুন</option>
                    @foreach($years as $y)<option value="{{ $y->id }}" @selected(request('academic_year_id') == $y->id)>{{ $y->name }}</option>@endforeach
                </select></div>
            <div class="col-md-3"><label>শ্রেণি</label>
                <select name="class_level" class="form-select" required>
                    <option value="">নির্বাচন করুন</option>
                    @foreach(config('college.classes') as $k => $v)<option value="{{ $k }}" @selected(request('class_level') == $k)>{{ $v }}</option>@endforeach
                </select></div>
            <div class="col-md-4"><label>পরীক্ষা</label>
                <select name="term" class="form-select" required>
                    <option value="">নির্বাচন করুন</option>
                    @foreach(config('college.terms') as $k => $v)<option value="{{ $k }}" @selected(request('term') == $k)>{{ $v }}</option>@endforeach
                </select></div>
            <div class="col-md-2 d-grid"><button class="btn-site justify-content-center"><i class="bi bi-search"></i> খুঁজুন</button></div>
        </div>
    </form>

    @if($searched)
        <div class="article">
            @if($result && $result->fileUrl())
                <div class="file-card" style="margin-top:0">
                    <span class="file-ico"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                    <div><b>ফলাফল প্রকাশিত হয়েছে</b><small>PDF ডকুমেন্ট</small></div>
                    <a class="btn-site" href="{{ $result->fileUrl() }}" target="_blank" rel="noopener" download><i class="bi bi-download"></i> ডাউনলোড</a>
                </div>
                <iframe class="pdf-frame" src="{{ $result->fileUrl() }}" title="পরীক্ষার ফলাফল"></iframe>
            @else
                <div class="empty"><i class="bi bi-emoji-neutral"></i>এই নির্বাচনের জন্য কোনো ফলাফল পাওয়া যায়নি।</div>
            @endif
        </div>
    @else
        <div class="panel"><div class="empty"><i class="bi bi-funnel"></i>উপরের ফর্ম থেকে শিক্ষাবর্ষ, শ্রেণি ও পরীক্ষা নির্বাচন করে ফলাফল দেখুন।</div></div>
    @endif
</div>
@endsection
