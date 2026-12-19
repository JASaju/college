@extends('admin.layout')
@section('title', $title)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $title }}</h1>
    @if($canCreate)<a class="btn btn-primary" href="{{ route($routeName.'.create') }}"><i class="bi bi-plus-lg"></i> নতুন যুক্ত করুন</a>@endif
</div>
<div class="card shadow-sm"><div class="card-body table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr>@foreach($columns as $label => $_)<th>{{ $label }}</th>@endforeach<th style="width:120px"></th></tr></thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                @foreach($columns as $label => $attr)
                    <td>{{ is_callable($attr) ? $attr($item) : data_get($item, $attr) }}</td>
                @endforeach
                <td class="text-end text-nowrap">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route($routeName.'.edit', $item->id) }}"><i class="bi bi-pencil-square"></i></a>
                    <form class="d-inline" method="post" action="{{ route($routeName.'.destroy', $item->id) }}" data-confirm="মুছে ফেলতে চান?">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash3"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($columns) + 1 }}" class="text-muted">কোনো তথ্য নেই।</td></tr>
        @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $items->links() }}</div>
</div></div>
@endsection
