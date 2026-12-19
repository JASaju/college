@extends('admin.layout')
@section('title', $title)

@section('content')
<h1 class="h3 mb-3">{{ $title }} — {{ $record->exists ? 'সম্পাদনা' : 'নতুন' }}</h1>
<div class="row g-3">
    <div class="{{ $aside ? 'col-lg-7' : 'col-lg-8' }}">
        <div class="card shadow-sm"><div class="card-body">
            <form method="post" enctype="multipart/form-data"
                  action="{{ $record->exists ? route($routeName.'.update', $record->id) : route($routeName.'.store') }}">
                @csrf
                @if($record->exists) @method('PUT') @endif

                @foreach($fields as $f)
                    @php($name = $f['name'])
                    @php($val = old($name, $record->{$name} ?? null))
                    @php($req = ! empty($f['required']))
                    <div class="mb-3">
                        @if($f['type'] === 'checkbox')
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="{{ $name }}" id="f_{{ $name }}" value="1"
                                       @checked(old($name, $record->exists ? $record->{$name} : ($name === 'is_published'))) >
                                <label class="form-check-label" for="f_{{ $name }}">{{ $f['label'] }}</label>
                            </div>
                        @else
                            <label class="form-label" for="f_{{ $name }}">{{ $f['label'] }} @if($req)<span class="text-danger">*</span>@endif</label>
                            @switch($f['type'])
                                @case('textarea')
                                    <textarea class="form-control" rows="4" id="f_{{ $name }}" name="{{ $name }}">{{ $val }}</textarea>
                                    @break
                                @case('richtext')
                                    <input id="f_{{ $name }}" type="hidden" name="{{ $name }}" value="{{ $val }}">
                                    <trix-editor input="f_{{ $name }}" class="bg-white" style="min-height:260px"></trix-editor>
                                    @break
                                @case('select')
                                    <select class="form-select" id="f_{{ $name }}" name="{{ $name }}" @required($req)>
                                        <option value="">— নির্বাচন করুন —</option>
                                        @foreach($f['options'] as $k => $label)
                                            <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @break
                                @case('file')
                                    <div class="upload-control">
                                        <input class="form-control" type="file" id="f_{{ $name }}" name="{{ $name }}" accept="{{ $f['accept'] ?? '' }}" data-upload-input>
                                        @if(!empty($f['help']))<small class="upload-help">{{ $f['help'] }}</small>@endif
                                        <div class="upload-preview" data-upload-preview aria-live="polite">
                                            @if($record->exists && $record->{$name})
                                                @php($extension = strtolower(pathinfo($record->{$name}, PATHINFO_EXTENSION)))
                                                @if(in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true))
                                                    <img class="upload-preview-image" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->{$name}) }}" alt="বর্তমান ছবি">
                                                @else
                                                    <span class="upload-file-icon"><i class="bi bi-file-earmark-pdf"></i></span>
                                                @endif
                                                <span class="upload-file-name">বর্তমান ফাইল</span>
                                                <a class="upload-file-link" target="_blank" rel="noopener noreferrer" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($record->{$name}) }}">দেখুন</a>
                                                <small>নতুন ফাইল নির্বাচন করলে এটি প্রতিস্থাপিত হবে।</small>
                                            @else
                                                <span class="upload-file-icon"><i class="bi bi-cloud-arrow-up"></i></span>
                                                <span data-upload-filename>কোনো ফাইল নির্বাচন করা হয়নি</span>
                                            @endif
                                        </div>
                                    </div>
                                    @break
                                @case('date')
                                    <input class="form-control" type="date" id="f_{{ $name }}" name="{{ $name }}"
                                           value="{{ $val instanceof \Carbon\CarbonInterface ? $val->toDateString() : $val }}" @required($req)>
                                    @break
                                @case('number')
                                    <input class="form-control" type="number" step="{{ $f['step'] ?? 1 }}" id="f_{{ $name }}" name="{{ $name }}" value="{{ $val }}" @required($req)>
                                    @break
                                @default
                                    <input class="form-control" type="text" id="f_{{ $name }}" name="{{ $name }}" value="{{ $val }}" @required($req)>
                            @endswitch
                        @endif
                    </div>
                @endforeach

                <button class="btn btn-primary">সংরক্ষণ করুন</button>
                <a class="btn btn-link" href="{{ route($routeName.'.index') }}">বাতিল</a>
            </form>
        </div></div>
    </div>
    @if($aside)<div class="col-lg-5">@include($aside)</div>@endif
</div>
@endsection
