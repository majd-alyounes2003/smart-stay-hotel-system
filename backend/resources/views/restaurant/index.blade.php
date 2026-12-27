@extends('layouts.app')
@section('title', 'meta.restaurant.title')
@section('description', 'meta.restaurant.description')
@section('og_image', config('hotel.images.restaurant'))

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.restaurant'), 'eyebrow' => 'restaurant.eyebrow', 'title' => 'restaurant.title', 'subtitle' => 'restaurant.subtitle'])
@endsection

@section('content')
{{-- Presentation --}}
<section class="section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="editorial-media">
                    <div class="media-main">
                        <img src="{{ img_url(config('hotel.images.restaurant_alt'), 900) }}" srcset="{{ img_srcset(config('hotel.images.restaurant_alt'), [480, 800, 1200]) }}"
                             sizes="(min-width: 992px) 45vw, 100vw" {{ ta('alt', 'restaurant.img_alt') }} loading="lazy" decoding="async" width="900" height="1125">
                    </div>
                    <div class="media-badge">
                        <strong dir="ltr">{{ config('hotel.restaurant.opens') }}</strong>
                        {{ t('restaurant.opens_daily') }}
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5" data-reveal>
                {{ t('restaurant.intro.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('restaurant.intro.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                {{ t('restaurant.intro.p1', [], 'p', 'lead-text') }}
                {{ t('restaurant.intro.p2', [], 'p', 'text-muted') }}
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('booking', ['tab' => 'table']) }}" class="btn btn-wine"><i class="bi bi-calendar2-check"></i> {{ t('nav.reserve_table') }}</a>
                    <a href="{{ route('menu') }}" class="btn btn-outline-wine"><i class="bi bi-bag"></i> {{ t('restaurant.order_online') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured dishes --}}
@if($featured->isNotEmpty())
<section class="section section-wine">
    <div class="container-xxl">
        <x-section-heading eyebrow="restaurant.featured.eyebrow" title="restaurant.featured.title" light />
        <div class="row g-4 justify-content-center">
            @foreach($featured as $dish)
                <div class="col-sm-6 col-lg-4" data-reveal data-reveal-delay="{{ $loop->index }}">
                    <div class="featured-dish">
                        @if($dish->image_url)
                            <img src="{{ img_url($dish->image_url, 700) }}" srcset="{{ img_srcset($dish->image_url, [400, 700, 1000]) }}" sizes="(min-width: 992px) 33vw, (min-width: 576px) 50vw, 100vw"
                                 {{ tm_attr('alt', $dish, 'name') }} loading="lazy" decoding="async" width="700" height="933">
                        @endif
                        <div class="featured-dish-body">
                            {{ tm($dish, 'name', 'h3') }}
                            <span class="price">{{ money($dish->price) }}</span>
                            @if($dish->description){{ tm($dish, 'description', 'p') }}@endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Full menu by category --}}
<section class="section" id="menu">
    <div class="container-xxl">
        <x-section-heading eyebrow="restaurant.menu.eyebrow" title="restaurant.menu.title" text="restaurant.menu.text" />
        <ul class="nav menu-tabs" role="tablist" data-reveal>
            @foreach($categories as $cat)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#cat-{{ $cat->id }}" type="button" role="tab"
                            aria-controls="cat-{{ $cat->id }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ tm($cat, 'name') }}</button>
                </li>
            @endforeach
        </ul>
        <div class="tab-content" data-reveal>
            @foreach($categories as $cat)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="cat-{{ $cat->id }}" role="tabpanel">
                    <div class="row g-0 gx-lg-5">
                        @forelse($cat->items as $item)
                            <div class="col-lg-6">
                                <div class="dish-card">
                                    @if($item->image_url)
                                        <div class="dish-thumb"><img src="{{ img_url($item->image_url, 200) }}" {{ tm_attr('alt', $item, 'name') }} loading="lazy" decoding="async" width="84" height="84"></div>
                                    @else
                                        <div class="dish-thumb is-empty" aria-hidden="true"><i class="bi bi-egg-fried"></i></div>
                                    @endif
                                    <div class="dish-body">
                                        <div class="dish-line">
                                            {{ tm($item, 'name', 'h3', 'dish-name') }}
                                            <span class="dish-dots" aria-hidden="true"></span>
                                            <span class="dish-price">{{ money($item->price) }}</span>
                                        </div>
                                        @if($item->description){{ tm($item, 'description', 'p', 'dish-desc') }}@endif
                                        @if($item->allergens)
                                            <span class="dish-allergens"><i class="bi bi-exclamation-triangle"></i> {{ t('restaurant.contains') }} {{ tmap(allergen_map($item->allergens)) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">{{ t('restaurant.menu.empty', [], 'p', 'text-center text-muted py-4') }}</div>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
        {{ t('restaurant.menu.note', [], 'p', 'small text-muted text-center mt-4 mb-0') }}
    </div>
</section>

{{-- Hours + reservation CTA --}}
<section class="cta-band">
    <img src="{{ img_url(config('hotel.images.restaurant'), 1600) }}" alt="" loading="lazy" decoding="async">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                {{ t('restaurant.reserve.eyebrow', [], 'p', 'eyebrow eyebrow-light') }}
                {{ t('restaurant.reserve.title', [], 'h2') }}
                {{ t('restaurant.reserve.text', [], 'p', 'opacity-75') }}
                <a href="{{ route('booking', ['tab' => 'table']) }}" class="btn btn-cream btn-lg mt-2">{{ t('nav.reserve_table') }}</a>
            </div>
            <div class="col-lg-5 offset-lg-1" data-reveal>
                <ul class="hours-list">
                    <li><span>{{ t('restaurant.hours.daily') }}</span><strong dir="ltr">{{ config('hotel.restaurant.opens') }} – {{ config('hotel.restaurant.closes') }}</strong></li>
                    <li><span>{{ t('restaurant.hours.room_service') }}</span><strong>{{ t('restaurant.hours.room_service_value') }}</strong></li>
                    <li><span>{{ t('restaurant.hours.party') }}</span><strong>{{ t('restaurant.hours.party_value', ['count' => config('hotel.restaurant.max_party')]) }}</strong></li>
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection
