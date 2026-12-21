@extends('layouts.app')
@section('title', 'meta.booking_detail.title')
@section('title_params', json_encode(['code' => $booking->code]))
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <a href="{{ route('admin.bookings') }}" class="link-arrow small mb-3"><i class="bi bi-arrow-left flip-rtl"></i> {{ t('admin.bookings.back') }}</a>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card-lux card-lux-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="booking-code h4 mb-0">{{ $booking->code }}</h1>
                    @include('partials.status-badge', ['status' => $booking->status, 'map' => \App\Models\Booking::STATUSES])
                </div>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted fw-normal">{{ t('admin.col.guest') }}</dt><dd class="col-7">{{ $booking->user->name }}<br><span class="text-muted">{{ $booking->user->email }}</span></dd>
                    <dt class="col-5 text-muted fw-normal">{{ t('form.phone') }}</dt><dd class="col-7" dir="ltr">{{ $booking->user->phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal">{{ t('admin.col.allergies') }}</dt><dd class="col-7">{{ $booking->user->allergies ?: '—' }}</dd>
                    <dt class="col-5 text-muted fw-normal">{{ t('admin.col.room') }}</dt><dd class="col-7">{{ $booking->room->number }} ({{ tm($booking->room->roomType, 'name') }})</dd>
                    <dt class="col-5 text-muted fw-normal">{{ t('admin.col.dates') }}</dt><dd class="col-7" dir="ltr">{{ $booking->check_in->format('Y-m-d') }} → {{ $booking->check_out->format('Y-m-d') }}</dd>
                    <dt class="col-5 text-muted fw-normal">{{ t('form.guests') }}</dt><dd class="col-7 mb-0">{{ $booking->guests }}</dd>
                </dl>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card-lux card-lux-body">
                {{ t('folio.title', [], 'h2', 'h4 mb-3') }}
                @include('partials.folio')
                <div class="d-flex gap-2 mt-3">
                    @if($booking->status === 'confirmed')
                        <form method="POST" action="{{ route('admin.bookings.checkin', $booking) }}">@csrf<button class="btn btn-wine"><i class="bi bi-box-arrow-in-right"></i> {{ t('admin.check_in') }}</button></form>
                    @elseif($booking->status === 'checked_in')
                        <form method="POST" action="{{ route('admin.bookings.checkout', $booking) }}" {{ confirm_attrs('admin.check_out_confirm', ['total' => money($booking->folio_total, 2)]) }}>@csrf<button class="btn btn-wine"><i class="bi bi-box-arrow-right"></i> {{ t('admin.check_out') }}</button></form>
                    @endif
                    <button type="button" class="btn btn-quiet no-print" onclick="window.print()"><i class="bi bi-printer"></i> {{ t('common.print') }}</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
