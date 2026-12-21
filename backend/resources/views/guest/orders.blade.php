@extends('layouts.app')
@section('title', 'طلباتي')
@section('content')
<h4 class="mb-3">طلباتي <small class="text-muted fs-6">(الصفحة بتتحدّث كل 10 ثواني)</small></h4>
@forelse($orders as $o)
    @php $colors = ['new' => 'secondary', 'preparing' => 'warning', 'ready' => 'info', 'delivered' => 'success', 'cancelled' => 'danger']; @endphp
    <div class="card p-3 mb-2">
        <div class="d-flex justify-content-between">
            <b>طلب #{{ $o->id }} · {{ $o->type_label }} {{ $o->table_number ? '(طاولة ' . $o->table_number . ')' : '' }}</b>
            <span class="badge bg-{{ $colors[$o->status] ?? 'secondary' }}">{{ $o->status_label }}</span>
        </div>
        <div class="small text-muted">
            @foreach($o->items as $i){{ $i->quantity }}× {{ $i->menuItem->name }}@if(!$loop->last)، @endif @endforeach
        </div>
        <div class="small">المجموع: <b>${{ number_format($o->total, 2) }}</b> @if($o->charge_to_room)<span class="badge bg-light text-dark">عفاتورة الغرفة</span>@endif</div>
    </div>
@empty
    <div class="alert alert-info">ما عندك طلبات. <a href="{{ route('menu') }}">شوف المنيو</a></div>
@endforelse
@endsection
@push('scripts')<script>setTimeout(() => location.reload(), 10000);</script>@endpush
