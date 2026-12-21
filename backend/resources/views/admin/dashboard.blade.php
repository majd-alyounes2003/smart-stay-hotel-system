@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')
<h4 class="mb-3"><i class="bi bi-speedometer2"></i> لوحة التحكم</h4>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['نسبة الإشغال', $stats['occupancy_rate'] . '%', "{$stats['occupied']} من {$stats['total_rooms']} غرفة", 'bi-pie-chart'],
            ['وصول اليوم', $stats['arrivals'], 'حجوزات بتوصل اليوم', 'bi-box-arrow-in-left'],
            ['مغادرة اليوم', $stats['departures'], 'نزلاء بيطلعوا اليوم', 'bi-box-arrow-right'],
            ['طلبات المطبخ', $stats['active_orders'], 'طلبات شغّالة هلّق', 'bi-fire'],
            ['إيراد الغرف (الشهر)', '$' . number_format($stats['room_revenue']), 'من الحجوزات', 'bi-cash-stack'],
            ['ADR', '$' . $stats['adr'], 'متوسط سعر الليلة', 'bi-tag'],
            ['RevPAR', '$' . $stats['revpar'], 'الإيراد لكل غرفة متاحة', 'bi-graph-up'],
            ['إيراد المطعم (الشهر)', '$' . number_format($stats['restaurant_revenue']), 'من الطلبات', 'bi-cup-hot'],
        ];
    @endphp
    @foreach($cards as [$label, $value, $hint, $icon])
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3 h-100">
                <div class="text-muted small"><i class="bi {{ $icon }}"></i> {{ $label }}</div>
                <div class="value">{{ $value }}</div>
                <div class="small text-muted">{{ $hint }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card p-3"><h6>مبيعات المطعم آخر 7 أيام</h6><canvas id="salesChart" height="110"></canvas></div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <h6>الأطباق الأكثر طلباً</h6>
            <ol class="mb-0">
                @forelse($topDishes as $d)<li>{{ $d->menuItem?->name }} <span class="text-muted">({{ $d->qty }})</span></li>
                @empty<li class="text-muted">لسا ما في طلبات</li>@endforelse
            </ol>
        </div>
    </div>
</div>

<div class="card p-3 mt-4">
    <h6>آخر الحجوزات</h6>
    <table class="table table-sm mb-0">
        <thead><tr><th>الرمز</th><th>النزيل</th><th>الغرفة</th><th>التواريخ</th><th>الحالة</th></tr></thead>
        <tbody>
        @foreach($latestBookings as $b)
            <tr>
                <td><a href="{{ route('admin.bookings.show', $b) }}">{{ $b->code }}</a></td>
                <td>{{ $b->user->name }}</td><td>{{ $b->room->number }}</td>
                <td class="small">{{ $b->check_in->format('m-d') }} ← {{ $b->check_out->format('m-d') }}</td>
                <td><span class="badge bg-secondary">{{ $b->status_label }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const sales = @json($salesChart);
    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: sales.map(s => s.date.slice(5)),
            datasets: [{ label: 'المبيعات $', data: sales.map(s => s.total), backgroundColor: '#0f4c5c', borderRadius: 6 }]
        },
        options: { plugins: { legend: { display: false } } }
    });
</script>
@endpush
