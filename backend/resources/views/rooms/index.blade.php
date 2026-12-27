@extends('layouts.app')
@section('title', 'meta.rooms.title')
@section('description', 'meta.rooms.description')
@section('og_image', config('hotel.images.rooms'))

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.rooms'), 'eyebrow' => 'rooms.eyebrow', 'title' => 'rooms.title', 'subtitle' => 'rooms.subtitle'])
@endsection

@section('content')
<section class="section">
    <div class="container-xxl">
        <x-section-heading eyebrow="rooms.list.eyebrow" title="rooms.list.title" text="rooms.list.text" />
        <div class="row g-4">
            @foreach($roomTypes as $type)
                <div class="col-md-6 col-lg-4"><x-room-card :room="$type" :free="$tonight[$type->id] ?? 0" /></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Comparison table: prices and what each room offers --}}
<section class="section section-sand">
    <div class="container-xxl">
        <x-section-heading eyebrow="rooms.compare.eyebrow" title="rooms.compare.title" />
        <div class="card-lux overflow-auto" data-reveal>
            <table class="table table-lux">
                <thead>
                    <tr><th>{{ t('rooms.compare.room') }}</th><th>{{ t('rooms.compare.guests') }}</th><th>{{ t('rooms.compare.amenities') }}</th><th>{{ t('rooms.compare.price') }}</th><th></th></tr>
                </thead>
                <tbody>
                @foreach($roomTypes as $type)
                    <tr>
                        <td><a href="{{ route('rooms.show', $type) }}" class="fw-semibold">{{ tm($type, 'name') }}</a></td>
                        <td>{{ t('rooms.capacity', ['count' => $type->capacity]) }}</td>
                        <td class="small text-muted">
                            @foreach($type->amenities ?? [] as $a){{ t("amenity.$a") }}@if(! $loop->last) · @endif @endforeach
                        </td>
                        <td class="text-nowrap"><strong class="text-wine">{{ money($type->price_per_night) }}</strong> <small class="text-muted">{{ t('rooms.per_night') }}</small></td>
                        <td class="text-end"><a href="{{ route('booking', ['room' => $type->id]) }}" class="btn btn-wine btn-sm">{{ t('common.book') }}</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ t('rooms.compare.note', ['in' => config('hotel.check_in_time'), 'out' => config('hotel.check_out_time')], 'p', 'small text-muted text-center mt-3 mb-0') }}
    </div>
</section>
@endsection
