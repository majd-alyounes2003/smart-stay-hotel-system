@extends('layouts.app')
@section('title', 'meta.room.title')
@section('title_params', json_encode(['room' => $room->trMap('name')], JSON_UNESCAPED_UNICODE))
@section('description', 'meta.rooms.description')
@section('og_image', $room->image_url ?: config('hotel.images.rooms'))
@section('inline_errors', '1')

@section('hero')
    @include('partials.page-hero', [
        'image' => $room->image_url ?: config('hotel.images.rooms'),
        'eyebrow' => 'rooms.detail.eyebrow',
        'title' => 'rooms.detail.heading',
        'titleParams' => ['room' => $room->trMap('name')],
        'parent' => ['rooms.index', 'nav.rooms'],
        'crumb' => tm($room, 'name'),
    ])
@endsection

@section('content')
@php $icons = config('hotel.amenity_icons'); @endphp
<section class="section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-7">
                <div data-reveal>
                    @if($room->image_url)
                        <div class="room-card-media rounded-3 overflow-hidden mb-4 shadow-sm" style="aspect-ratio:16/10">
                            <img src="{{ img_url($room->image_url, 1200) }}" srcset="{{ img_srcset($room->image_url, [600, 900, 1200, 1600]) }}" sizes="(min-width: 992px) 58vw, 100vw"
                                 {{ tm_attr('alt', $room, 'name') }} decoding="async" width="1200" height="750">
                        </div>
                    @endif
                    {{ t('rooms.detail.about', [], 'p', 'eyebrow') }}
                    {{ tm($room, 'description', 'p', 'lead-text') }}
                    {{ t('rooms.detail.intro', [], 'p', 'text-muted') }}
                </div>

                <div class="mt-5" data-reveal>
                    {{ t('rooms.detail.amenities', [], 'h2', 'h3 mb-4') }}
                    <div class="row g-3">
                        @foreach($room->amenities ?? [] as $a)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-3 p-3 bg-white rounded-3 border" style="border-color:var(--line)!important">
                                    <span class="feature-icon m-0" style="width:46px;height:46px;font-size:1.15rem"><i class="bi {{ $icons[$a] ?? 'bi-check2' }}"></i></span>
                                    <span>{{ t("amenity.$a") }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 card-lux card-lux-body" data-reveal>
                    {{ t('rooms.detail.policies', [], 'h2', 'h4 mb-3') }}
                    <ul class="hours-list">
                        <li style="border-color:var(--line)"><span>{{ t('services.times.check_in') }}</span><strong dir="ltr">{{ config('hotel.check_in_time') }}</strong></li>
                        <li style="border-color:var(--line)"><span>{{ t('services.times.check_out') }}</span><strong dir="ltr">{{ config('hotel.check_out_time') }}</strong></li>
                        <li style="border-color:var(--line)"><span>{{ t('rooms.detail.cancellation') }}</span><span class="text-muted">{{ t('rooms.detail.cancellation_text') }}</span></li>
                    </ul>
                </div>
            </div>

            {{-- Booking panel --}}
            <div class="col-lg-5">
                <aside class="form-panel position-sticky" style="top:calc(var(--header-h) + 1.5rem)" data-reveal>
                    <div class="d-flex justify-content-between align-items-baseline mb-1">
                        <span class="order-total">{{ money($room->price_per_night) }}</span>
                        <span class="text-muted">{{ t('rooms.per_night') }}</span>
                    </div>
                    <ul class="room-meta mb-3">
                        <li><i class="bi bi-people"></i> {{ t('rooms.capacity', ['count' => $room->capacity]) }}</li>
                        <li class="{{ $freeTonight ? 'text-success-lux' : 'text-muted' }}"><i class="bi bi-calendar-check"></i>
                            {{ $freeTonight ? t('rooms.free_tonight', ['count' => $freeTonight]) : t('rooms.full_tonight') }}</li>
                    </ul>
                    <hr style="border-color:var(--line)">
                    @include('partials.room-booking-form', ['roomTypes' => collect([$room]), 'selected' => $room->id, 'compact' => true])
                </aside>
            </div>
        </div>
    </div>
</section>

@if($others->isNotEmpty())
<section class="section section-sand">
    <div class="container-xxl">
        <x-section-heading eyebrow="rooms.others.eyebrow" title="rooms.others.title" />
        <div class="row g-4 justify-content-center">
            @foreach($others as $other)
                <div class="col-md-6 col-lg-4"><x-room-card :room="$other" /></div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
