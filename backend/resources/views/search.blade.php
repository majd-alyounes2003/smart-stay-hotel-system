@extends('layouts.app')
@section('title', 'meta.search.title')
@section('description', 'meta.rooms.description')
@section('noindex', '1')

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.rooms'), 'eyebrow' => 'search.eyebrow', 'title' => 'search.title', 'compact' => true, 'parent' => ['booking', 'nav.book_now']])
@endsection

@section('content')
<section class="section">
    <div class="container-xxl">
        <div class="card-lux card-lux-body d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5" data-reveal>
            <div class="d-flex flex-wrap gap-4">
                <span><i class="bi bi-calendar2 text-wine"></i> <small class="text-muted">{{ t('form.check_in') }}</small> <strong dir="ltr">{{ $search['check_in'] }}</strong></span>
                <span><i class="bi bi-calendar2-check text-wine"></i> <small class="text-muted">{{ t('form.check_out') }}</small> <strong dir="ltr">{{ $search['check_out'] }}</strong></span>
                <span><i class="bi bi-people text-wine"></i> <small class="text-muted">{{ t('form.guests') }}</small> <strong>{{ $search['guests'] }}</strong></span>
            </div>
            <a href="{{ route('booking') }}" class="btn btn-quiet btn-sm"><i class="bi bi-pencil"></i> {{ t('search.change') }}</a>
        </div>

        @forelse($results as $type)
            <article class="room-card flex-md-row mb-4" data-reveal>
                <a href="{{ route('rooms.show', $type) }}" class="room-card-media flex-shrink-0" style="flex-basis:38%;aspect-ratio:auto;min-height:240px" tabindex="-1" aria-hidden="true">
                    @if($type->image_url)
                        <img src="{{ img_url($type->image_url, 800) }}" {{ tm_attr('alt', $type, 'name') }} loading="lazy" decoding="async">
                    @endif
                </a>
                <div class="room-card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 align-items-start">
                        <h2 class="room-card-title mb-1"><a href="{{ route('rooms.show', $type) }}">{{ tm($type, 'name') }}</a></h2>
                        <span class="badge-soft badge-success">{{ t('search.free_rooms', ['count' => $type->free_rooms]) }}</span>
                    </div>
                    {{ tm($type, 'description', 'p', 'room-card-text') }}
                    <ul class="room-meta"><li><i class="bi bi-people"></i> {{ t('rooms.capacity', ['count' => $type->capacity]) }}</li></ul>
                    <div class="room-card-actions">
                        <div>
                            <span class="small text-muted d-block">{{ t('search.total', ['nights' => $type->nights, 'price' => money($type->price_per_night)]) }}</span>
                            <span class="order-total">{{ money($type->total_price) }}</span>
                        </div>
                        @auth
                            <form method="POST" action="{{ route('bookings.store') }}">
                                @csrf
                                <input type="hidden" name="room_type_id" value="{{ $type->id }}">
                                <input type="hidden" name="check_in" value="{{ $search['check_in'] }}">
                                <input type="hidden" name="check_out" value="{{ $search['check_out'] }}">
                                <input type="hidden" name="guests" value="{{ $search['guests'] }}">
                                <button type="submit" class="btn btn-wine">{{ t('search.book_now') }}</button>
                            </form>
                        @else
                            <a href="{{ route('login', ['redirect' => request()->getRequestUri()]) }}" class="btn btn-wine">{{ t('search.login_to_book') }}</a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state" data-reveal>
                <i class="bi bi-calendar-x"></i>
                {{ t('search.none_title', [], 'h2', 'h4') }}
                {{ t('search.none_text', [], 'p') }}
                <a href="{{ route('booking') }}" class="btn btn-wine">{{ t('search.change') }}</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
