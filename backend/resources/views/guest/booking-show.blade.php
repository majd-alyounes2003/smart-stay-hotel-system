@extends('layouts.app')
@section('title', 'تفاصيل الحجز')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-4 text-center">
            <h6>المفتاح الرقمي</h6>
            {{-- QR بيتولّد من رمز الحجز --}}
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($booking->code) }}" class="mx-auto my-2" width="200" height="200" alt="QR">
            <b class="fs-5">{{ $booking->code }}</b>
            <span class="badge bg-info mt-2">{{ $booking->status_label }}</span>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-4 mb-3">
            <h5>{{ $booking->room->roomType->name }}، غرفة {{ $booking->room->number }} (الطابق {{ $booking->room->floor }})</h5>
            <p class="mb-0 text-muted">من {{ $booking->check_in->format('Y-m-d') }} لـ {{ $booking->check_out->format('Y-m-d') }} · {{ $booking->nights }} ليالي · {{ $booking->guests }} أشخاص</p>
        </div>
        <div class="card p-4">
            <h5 class="mb-3"><i class="bi bi-receipt"></i> الفاتورة الموحّدة</h5>
            <table class="table">
                <thead><tr><th>البند</th><th>النوع</th><th>التاريخ</th><th class="text-end">المبلغ</th></tr></thead>
                <tbody>
                @foreach($booking->folioItems as $item)
                    <tr>
                        <td>{{ $item->description }}</td>
                        <td><span class="badge bg-light text-dark">{{ ['room' => 'إقامة', 'restaurant' => 'مطعم', 'service' => 'خدمة'][$item->source] ?? $item->source }}</span></td>
                        <td class="small">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                        <td class="text-end">${{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr class="fw-bold"><td colspan="3">المجموع</td><td class="text-end">${{ number_format($booking->folio_total, 2) }}</td></tr></tfoot>
            </table>
            @if($booking->paid)<div class="alert alert-success mb-0">✔ تم الدفع</div>@endif
            @if($booking->status === 'confirmed')
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('متأكد بدك تلغي الحجز؟')">
                    @csrf <button class="btn btn-outline-danger btn-sm">إلغاء الحجز</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
