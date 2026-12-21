@extends('layouts.app')
@section('title', 'الحجوزات')
@section('content')
<h4 class="mb-3">إدارة الحجوزات</h4>
<form class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="ابحث بالرمز أو اسم النزيل"></div>
    <div class="col-md-3">
        <select name="status" class="form-select">
            <option value="">كل الحالات</option>
            @foreach(\App\Models\Booking::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">فلترة</button></div>
</form>

<div class="card p-3">
<table class="table align-middle mb-0">
    <thead><tr><th>الرمز</th><th>النزيل</th><th>الغرفة</th><th>الوصول</th><th>المغادرة</th><th>الحالة</th><th>المجموع</th><th></th></tr></thead>
    <tbody>
    @foreach($bookings as $b)
        <tr>
            <td><a href="{{ route('admin.bookings.show', $b) }}">{{ $b->code }}</a></td>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->room->number }} <span class="small text-muted">{{ $b->room->roomType->name }}</span></td>
            <td>{{ $b->check_in->format('Y-m-d') }}</td>
            <td>{{ $b->check_out->format('Y-m-d') }}</td>
            <td><span class="badge bg-secondary">{{ $b->status_label }}</span></td>
            <td>${{ number_format($b->folio_total, 2) }}</td>
            <td>
                @if($b->status === 'confirmed')
                    <form method="POST" action="{{ route('admin.bookings.checkin', $b) }}">@csrf<button class="btn btn-sm btn-success">Check-in</button></form>
                @elseif($b->status === 'checked_in')
                    <form method="POST" action="{{ route('admin.bookings.checkout', $b) }}" onsubmit="return confirm('تأكيد المغادرة ودفع ${{ $b->folio_total }}؟')">@csrf<button class="btn btn-sm btn-warning">Check-out ودفع</button></form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $bookings->links('pagination::bootstrap-5') }}</div>
@endsection
