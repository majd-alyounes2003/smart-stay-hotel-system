@extends('layouts.app')
@section('title', 'حجز ' . $booking->code)
@section('content')
<a href="{{ route('admin.bookings') }}" class="small">← رجوع للحجوزات</a>
<div class="row g-4 mt-1">
    <div class="col-md-5">
        <div class="card p-4">
            <h5>{{ $booking->code }} <span class="badge bg-secondary">{{ $booking->status_label }}</span></h5>
            <p class="mb-1"><b>النزيل:</b> {{ $booking->user->name }} ({{ $booking->user->email }})</p>
            <p class="mb-1"><b>الموبايل:</b> {{ $booking->user->phone ?? '-' }}</p>
            <p class="mb-1"><b>الحساسيات:</b> {{ $booking->user->allergies ?? 'لا يوجد' }}</p>
            <p class="mb-1"><b>الغرفة:</b> {{ $booking->room->number }} ({{ $booking->room->roomType->name }})</p>
            <p class="mb-0"><b>الفترة:</b> {{ $booking->check_in->format('Y-m-d') }} ← {{ $booking->check_out->format('Y-m-d') }}</p>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card p-4">
            <h5>الفاتورة الموحّدة (Folio)</h5>
            <table class="table">
                @foreach($booking->folioItems as $item)
                    <tr><td>{{ $item->description }}</td><td class="text-end">${{ number_format($item->amount, 2) }}</td></tr>
                @endforeach
                <tr class="fw-bold"><td>المجموع</td><td class="text-end">${{ number_format($booking->folio_total, 2) }}</td></tr>
            </table>
            @if($booking->status === 'confirmed')
                <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">@csrf<button class="btn btn-success">تسجيل الوصول (Check-in)</button></form>
            @elseif($booking->status === 'checked_in')
                <form method="POST" action="{{ route('admin.bookings.checkout', $booking) }}">@csrf<button class="btn btn-warning">المغادرة والدفع (Check-out)</button></form>
            @endif
        </div>
    </div>
</div>
@endsection
