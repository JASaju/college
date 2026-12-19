@extends('layouts.app')
@section('title', 'দৈনিক উপস্থিতি রিপোর্ট')

@section('content')
@include('partials.page-header', ['title' => 'দৈনিক উপস্থিতি রিপোর্ট'])
<div class="wrap content-wrap">
    <form method="get" class="filter">
        <div class="row g-3 align-items-end">
            <div class="col-md-4"><label>তারিখ</label><input type="date" name="date" value="{{ $date }}" class="form-control" required></div>
            <div class="col-md-2 d-grid"><button class="btn-site justify-content-center"><i class="bi bi-search"></i> খুঁজুন</button></div>
        </div>
    </form>

    @if($date)
        <div class="article mb-4">
            @if($report && $report->fileUrl())
                <div class="file-card" style="margin-top:0">
                    <span class="file-ico"><i class="bi bi-file-earmark-pdf-fill"></i></span>
                    <div><b>{{ \App\Support\Bn::date($report->report_date) }} তারিখের রিপোর্ট</b><small>PDF ডকুমেন্ট</small></div>
                    <a class="btn-site" href="{{ $report->fileUrl() }}" target="_blank" rel="noopener" download><i class="bi bi-download"></i> ডাউনলোড</a>
                </div>
                <iframe class="pdf-frame" src="{{ $report->fileUrl() }}" title="উপস্থিতি রিপোর্ট"></iframe>
            @else
                <div class="empty"><i class="bi bi-calendar-x"></i>এই তারিখের কোনো রিপোর্ট পাওয়া যায়নি।</div>
            @endif
        </div>
    @endif

    <div class="panel">
        <div class="panel-head"><h3><i class="bi bi-clock-history"></i> সাম্প্রতিক রিপোর্ট</h3></div>
        <div style="padding:20px 24px" class="chips">
            @forelse($recent as $r)
                <a class="chip" href="{{ route('attendance', ['date' => $r->report_date->toDateString()]) }}"><i class="bi bi-calendar3"></i>{{ \App\Support\Bn::date($r->report_date) }}</a>
            @empty
                <span class="text-muted">কোনো রিপোর্ট নেই।</span>
            @endforelse
        </div>
    </div>
</div>
@endsection
