@extends('layouts.app')
@section('title', 'meta.booking.title')
@section('description', 'meta.booking.description')
@section('og_image', config('hotel.images.booking'))
@section('inline_errors', '1')

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.booking'), 'eyebrow' => 'booking.eyebrow', 'title' => 'booking.title', 'subtitle' => 'booking.subtitle', 'compact' => true])
@endsection

@section('content')
@php
    // After a failed submit, reopen the tab the visitor was using.
    $tab = $errors->hasAny(['party_size', 'time', 'date', 'name', 'phone', 'email']) ? 'table' : $tab;
@endphp
<section class="section">
    <div class="container-xxl">
        <ul class="nav booking-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $tab === 'room' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-room" type="button" role="tab" aria-controls="tab-room" aria-selected="{{ $tab === 'room' ? 'true' : 'false' }}">
                    <i class="bi bi-door-open"></i> {{ t('booking.tab.room') }}
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $tab === 'table' ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-table" type="button" role="tab" aria-controls="tab-table" aria-selected="{{ $tab === 'table' ? 'true' : 'false' }}">
                    <i class="bi bi-cup-hot"></i> {{ t('booking.tab.table') }}
                </button>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Room booking --}}
            <div class="tab-pane fade {{ $tab === 'room' ? 'show active' : '' }}" id="tab-room" role="tabpanel">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-7 order-lg-2">
                        <div class="form-panel">
                            {{ t('booking.room.title', [], 'h2', 'h3 mb-1') }}
                            {{ t('booking.room.text', [], 'p', 'text-muted mb-4') }}
                            @include('partials.room-booking-form', ['roomTypes' => $roomTypes, 'selected' => $selected])
                        </div>
                    </div>
                    <div class="col-lg-5 order-lg-1">
                        {{ t('booking.room.choose', [], 'h2', 'h4 mb-3') }}
                        @foreach($roomTypes as $type)
                            <a href="{{ route('rooms.show', $type) }}" class="d-flex gap-3 align-items-center p-3 mb-3 bg-white rounded-3 border text-reset" style="border-color:var(--line)!important">
                                @if($type->image_url)
                                    <img src="{{ img_url($type->image_url, 240) }}" {{ tm_attr('alt', $type, 'name') }} width="96" height="72" class="rounded-2 object-fit-cover" loading="lazy">
                                @endif
                                <span class="flex-grow-1">
                                    {{ tm($type, 'name', 'strong', 'd-block text-wine-deep') }}
                                    <small class="text-muted">{{ t('rooms.capacity', ['count' => $type->capacity]) }}</small>
                                </span>
                                <span class="text-wine fw-semibold text-nowrap">{{ money($type->price_per_night) }}</span>
                            </a>
                        @endforeach
                        <div class="alert-lux alert-info-lux mt-4">
                            <i class="bi bi-shield-check text-wine"></i>
                            <div class="small">{{ t('booking.room.reassure') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Restaurant table reservation --}}
            <div class="tab-pane fade {{ $tab === 'table' ? 'show active' : '' }}" id="tab-table" role="tabpanel">
                <div class="row g-5 align-items-start">
                    <div class="col-lg-7 order-lg-2">
                        <div class="form-panel">
                            {{ t('booking.table.title', [], 'h2', 'h3 mb-1') }}
                            {{ t('booking.table.text', [], 'p', 'text-muted mb-4') }}
                            @include('partials.table-reservation-form', ['slots' => $slots])
                        </div>
                    </div>
                    <div class="col-lg-5 order-lg-1">
                        <div class="rounded-3 overflow-hidden shadow-sm mb-4" style="aspect-ratio:4/3">
                            <img src="{{ img_url(config('hotel.images.restaurant'), 800) }}" {{ ta('alt', 'restaurant.img_alt') }} class="w-100 h-100 object-fit-cover" loading="lazy">
                        </div>
                        {{ t('booking.table.side_title', [], 'h2', 'h4') }}
                        {{ t('booking.table.side_text', [], 'p', 'text-muted') }}
                        <a href="{{ route('restaurant') }}" class="link-arrow">{{ t('home.dining.menu') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
