@extends('layouts.app')
@section('title', 'meta.my_bookings.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head">
        <div>{{ t('guest.bookings.title', [], 'h1') }}{{ t('guest.bookings.text', [], 'p') }}</div>
        <a href="{{ route('booking') }}" class="btn btn-wine"><i class="bi bi-plus-lg"></i> {{ t('nav.book_room') }}</a>
    </div>
    @forelse($bookings as $b)
        <article class="card-lux p-3 p-md-4 mb-3 d-flex flex-wrap gap-3 align-items-center">
            @if($b->room->roomType->image_url)
                <img src="{{ img_url($b->room->roomType->image_url, 240) }}" alt="" width="110" height="80" class="rounded-2 object-fit-cover" loading="lazy">
            @endif
            <div class="flex-grow-1">
                <h2 class="h5 mb-1">{{ tm($b->room->roomType, 'name') }} · {{ t('common.room_n', ['number' => $b->room->number]) }}</h2>
                <div class="small text-muted">
                    <span dir="ltr">{{ $b->check_in->format('Y-m-d') }} → {{ $b->check_out->format('Y-m-d') }}</span>
                    · {{ t('common.code') }} <span class="fw-semibold" dir="ltr">{{ $b->code }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                @include('partials.status-badge', ['status' => $b->status, 'map' => \App\Models\Booking::STATUSES])
                <a href="{{ route('bookings.show', $b) }}" class="btn btn-outline-wine btn-sm">{{ t('guest.bookings.details') }}</a>
            </div>
        </article>
    @empty
        <div class="empty-state">
            <i class="bi bi-calendar2-heart"></i>
            {{ t('guest.bookings.empty', [], 'p') }}
            <a href="{{ route('booking') }}" class="btn btn-wine">{{ t('nav.book_room') }}</a>
        </div>
    @endforelse
</div>
@endsection
