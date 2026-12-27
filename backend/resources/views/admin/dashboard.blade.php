@extends('layouts.app')
@section('title', 'meta.dashboard.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head">
        <div>{{ t('admin.dashboard.title', [], 'h1') }}{{ t('admin.dashboard.text', [], 'p') }}</div>
        <span class="text-muted small" dir="ltr">{{ now()->format('Y-m-d') }}</span>
    </div>

    @php
        $cards = [
            ['admin.stat.occupancy', $stats['occupancy_rate'] . '%', ['admin.stat.occupancy_hint', ['occupied' => $stats['occupied'], 'total' => $stats['total_rooms']]], 'bi-pie-chart'],
            ['admin.stat.arrivals', $stats['arrivals'], ['admin.stat.arrivals_hint', []], 'bi-box-arrow-in-right'],
            ['admin.stat.departures', $stats['departures'], ['admin.stat.departures_hint', []], 'bi-box-arrow-right'],
            ['admin.stat.kitchen', $stats['active_orders'], ['admin.stat.kitchen_hint', []], 'bi-fire'],
            ['admin.stat.room_revenue', money($stats['room_revenue']), ['admin.stat.room_revenue_hint', []], 'bi-cash-stack'],
            ['admin.stat.adr', money($stats['adr'], 2), ['admin.stat.adr_hint', []], 'bi-tag'],
            ['admin.stat.revpar', money($stats['revpar'], 2), ['admin.stat.revpar_hint', []], 'bi-graph-up'],
            ['admin.stat.restaurant_revenue', money($stats['restaurant_revenue']), ['admin.stat.restaurant_revenue_hint', []], 'bi-cup-hot'],
        ];
    @endphp
    <div class="row g-3 mb-4">
        @foreach($cards as [$label, $value, $hint, $icon])
            <div class="col-6 col-lg-3">
                <div class="stat-card">
                    <div class="label"><i class="bi {{ $icon }}"></i> {{ t($label) }}</div>
                    <div class="value">{{ $value }}</div>
                    <div class="hint">{{ t($hint[0], $hint[1]) }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-lux card-lux-body h-100">
                {{ t('admin.dashboard.sales_chart', [], 'h2', 'h5 mb-3') }}
                <canvas id="salesChart" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-lux card-lux-body h-100">
                {{ t('admin.dashboard.top_dishes', [], 'h2', 'h5 mb-3') }}
                <ol class="mb-0 ps-3">
                    @forelse($topDishes as $d)
                        <li class="mb-2">@if($d->menuItem){{ tm($d->menuItem, 'name') }}@endif <span class="text-muted">({{ $d->qty }})</span></li>
                    @empty
                        <li class="text-muted list-unstyled">{{ t('admin.dashboard.no_orders') }}</li>
                    @endforelse
                </ol>
            </div>
        </div>
    </div>

    <div class="card-lux mt-4">
        <div class="card-lux-body pb-0 d-flex justify-content-between align-items-center">
            {{ t('admin.dashboard.latest', [], 'h2', 'h5 mb-0') }}
            <a href="{{ route('admin.bookings') }}" class="link-arrow small">{{ t('common.view_all') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
        </div>
        <div class="table-responsive mt-3">
            <table class="table table-lux">
                <thead><tr><th>{{ t('common.code') }}</th><th>{{ t('admin.col.guest') }}</th><th>{{ t('admin.col.room') }}</th><th>{{ t('admin.col.dates') }}</th><th>{{ t('common.status') }}</th></tr></thead>
                <tbody>
                @foreach($latestBookings as $b)
                    <tr>
                        <td><a href="{{ route('admin.bookings.show', $b) }}" dir="ltr">{{ $b->code }}</a></td>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->room->number }}</td>
                        <td class="small" dir="ltr">{{ $b->check_in->format('m-d') }} → {{ $b->check_out->format('m-d') }}</td>
                        <td>@include('partials.status-badge', ['status' => $b->status, 'map' => \App\Models\Booking::STATUSES])</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.min.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const sales = @json($salesChart);
    const chart = new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: sales.map(s => s.date.slice(5)),
            datasets: [{ label: '$', data: sales.map(s => s.total), backgroundColor: '#641E2B', hoverBackgroundColor: '#42121D', borderRadius: 4, maxBarThickness: 46 }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(100,30,43,.08)' }, ticks: { callback: v => '$' + v } } }
        }
    });
    document.addEventListener('ss:locale', () => chart.update());
});
</script>
@endpush
