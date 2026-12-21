@extends('layouts.app')
@section('title', 'meta.my_orders.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
@php $steps = ['new', 'preparing', 'ready', 'delivered']; @endphp
<div class="container-xxl py-5" id="ordersPage">
    <div class="page-head">
        <div>{{ t('guest.orders.title', [], 'h1') }}{{ t('guest.orders.text', [], 'p') }}</div>
        <a href="{{ route('menu') }}" class="btn btn-wine"><i class="bi bi-plus-lg"></i> {{ t('nav.order_food') }}</a>
    </div>
    @forelse($orders as $o)
        <article class="card-lux p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between gap-2 align-items-center">
                <h2 class="h5 mb-0">
                    {{ t('guest.orders.order_n', ['id' => $o->id]) }} · {{ t(\App\Models\Order::TYPES[$o->type] ?? $o->type) }}
                    @if($o->table_number)<small class="text-muted">({{ t('common.table_n', ['number' => $o->table_number]) }})</small>@endif
                </h2>
                @include('partials.status-badge', ['status' => $o->status, 'map' => \App\Models\Order::STATUSES])
            </div>
            @if($o->status !== 'cancelled')
                <div class="progress-steps" aria-hidden="true">
                    @foreach($steps as $i => $s)<span class="{{ array_search($o->status, $steps) >= $i ? 'done' : '' }}"></span>@endforeach
                </div>
            @endif
            <div class="small text-muted mt-2">
                @foreach($o->items as $i){{ $i->quantity }}× {{ tm($i->menuItem, 'name') }}@if(! $loop->last) · @endif @endforeach
            </div>
            <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">
                <strong class="text-wine">{{ money($o->total, 2) }}</strong>
                @if($o->charge_to_room)<span class="badge-soft badge-primary">{{ t('guest.orders.on_room_bill') }}</span>@endif
                <small class="text-muted ms-auto" dir="ltr">{{ $o->created_at->format('Y-m-d H:i') }}</small>
            </div>
        </article>
    @empty
        <div class="empty-state">
            <i class="bi bi-bag"></i>
            {{ t('guest.orders.empty', [], 'p') }}
            <a href="{{ route('menu') }}" class="btn btn-wine">{{ t('nav.order_food') }}</a>
        </div>
    @endforelse
    {{ t('guest.orders.auto_refresh', [], 'p', 'small text-muted text-center mt-4') }}
</div>
@endsection

@push('scripts')
<script>
    // Refresh the status every 15 seconds (only while the tab is visible).
    setInterval(() => { if (!document.hidden) location.reload(); }, 15000);
</script>
@endpush
