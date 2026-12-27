@extends('layouts.app')
@section('title', 'meta.booking_detail.title')
@section('title_params', json_encode(['code' => $booking->code]))
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <a href="{{ route('bookings.index') }}" class="link-arrow small mb-3"><i class="bi bi-arrow-left flip-rtl"></i> {{ t('guest.bookings.back') }}</a>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-lux card-lux-body text-center">
                {{ t('guest.booking.digital_key', [], 'h2', 'h5 mb-3') }}
                <div class="qr-box mb-3" style="{{ in_array($booking->status, ['confirmed', 'checked_in']) ? '' : 'opacity:.3' }}">
                    <div data-qr="{{ $booking->code }}" role="img" {{ ta('aria-label', 'guest.booking.qr_alt') }}></div>
                </div>
                <div class="booking-code">{{ $booking->code }}</div>
                <div class="mt-2">@include('partials.status-badge', ['status' => $booking->status, 'map' => \App\Models\Booking::STATUSES])</div>
                @if($booking->status === 'checked_in')
                    {{ t('guest.booking.qr_hint', [], 'p', 'small text-muted mt-3 mb-0') }}
                @endif
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card-lux card-lux-body mb-4">
                <h1 class="h3 mb-2">{{ tm($booking->room->roomType, 'name') }} · {{ t('common.room_n', ['number' => $booking->room->number]) }}</h1>
                <ul class="room-meta mb-0">
                    <li><i class="bi bi-building"></i> {{ t('common.floor_n', ['floor' => $booking->room->floor]) }}</li>
                    <li><i class="bi bi-calendar2"></i> <span dir="ltr">{{ $booking->check_in->format('Y-m-d') }} → {{ $booking->check_out->format('Y-m-d') }}</span></li>
                    <li><i class="bi bi-moon"></i> {{ t('common.nights', ['count' => $booking->nights]) }}</li>
                    <li><i class="bi bi-people"></i> {{ t('common.guests_count', ['count' => $booking->guests]) }}</li>
                </ul>
            </div>
            <div class="card-lux card-lux-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    {{ t('folio.title', [], 'h2', 'h4 mb-0') }}
                    <button type="button" class="btn btn-quiet btn-sm no-print" onclick="window.print()"><i class="bi bi-printer"></i> {{ t('common.print') }}</button>
                </div>
                @include('partials.folio')
                @if($booking->paid)
                    <div class="alert-lux alert-success-lux mt-3"><i class="bi bi-check2-circle"></i><div>{{ t('folio.paid') }}</div></div>
                @endif
                @if($booking->status === 'confirmed')
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-3 no-print" {{ confirm_attrs('guest.booking.cancel_confirm') }}>
                        @csrf <button type="submit" class="btn btn-danger-soft btn-sm"><i class="bi bi-x-circle"></i> {{ t('guest.booking.cancel') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('vendor/qrcode/qrcode.js') }}" defer></script>
<script>
    // The QR (digital key) is drawn in the browser: the booking code never leaves the site.
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-qr]').forEach((el) => {
            const qr = qrcode(0, 'M');
            qr.addData(el.dataset.qr);
            qr.make();
            el.innerHTML = qr.createSvgTag({ cellSize: 6, margin: 0, scalable: true });
        });
    });
</script>
@endpush
