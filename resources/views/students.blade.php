@extends('layouts.app')
@section('title', 'শিক্ষার্থীর তথ্য')

@section('content')
@include('partials.page-header', ['title' => 'শিক্ষার্থীর তথ্য'])
<div class="wrap content-wrap">
    <div class="total-banner reveal">
        <i class="bi bi-mortarboard-fill"></i>
        <div><b>{{ \App\Support\Bn::digits($total) }}</b><div>বর্তমান মোট শিক্ষার্থী</div></div>
    </div>
    @php
        $blocks = [
            ['শ্রেণি অনুযায়ী', 'bi-layers-fill', config('college.classes'), $byClass],
            ['বিভাগ অনুযায়ী', 'bi-diagram-3-fill', config('college.groups'), $byGroup],
            ['লিঙ্গ অনুযায়ী', 'bi-gender-ambiguous', config('college.genders'), $byGender],
        ];
    @endphp
    <div class="stat-cards">
        @foreach($blocks as [$heading, $icon, $labels, $data])
            <div class="panel reveal">
                <div class="panel-head"><h3><i class="bi {{ $icon }}"></i> {{ $heading }}</h3></div>
                <div class="bars">
                    @foreach($labels as $k => $v)
                        @php $n = (int) ($data[$k] ?? 0); $pct = $total > 0 ? round($n / $total * 100) : 0; @endphp
                        <div class="bar-row">
                            <div class="top"><span>{{ $v }}</span><span>{{ \App\Support\Bn::digits($n) }}</span></div>
                            <div class="bar"><i style="width:{{ $pct }}%"></i></div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
