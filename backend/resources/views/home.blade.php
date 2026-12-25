@extends('layouts.app')
@section('title', 'meta.home.title')
@section('description', 'meta.home.description')

@push('head')
    @php
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Hotel',
            'name' => config('hotel.name'),
            'description' => __('meta.home.description'),
            'url' => url('/'),
            'telephone' => config('hotel.contact.phone'),
            'email' => config('hotel.contact.email'),
            'image' => img_url(config('hotel.images.hero.0'), 1200),
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => config('hotel.address.' . app()->getLocale())],
            'geo' => ['@type' => 'GeoCoordinates', 'latitude' => config('hotel.contact.lat'), 'longitude' => config('hotel.contact.lng')],
            'checkinTime' => config('hotel.check_in_time'),
            'checkoutTime' => config('hotel.check_out_time'),
            'priceRange' => $roomTypes->isNotEmpty() ? money($roomTypes->min('price_per_night')) . ' - ' . money($roomTypes->max('price_per_night')) : null,
            'amenityFeature' => collect(config('hotel.services'))->keys()->map(fn ($s) => ['@type' => 'LocationFeatureSpecification', 'name' => __("service.$s.title"), 'value' => true])->values(),
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode(array_filter($schema), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('hero')
<section class="hero" aria-labelledby="heroTitle">
    <div class="hero-slides" aria-hidden="true">
        @foreach(config('hotel.images.hero') as $i => $photo)
            <div class="hero-slide {{ $i === 0 ? 'is-active' : '' }}">
                @if($i === 0)
                    <img src="{{ img_url($photo, 1600) }}" srcset="{{ img_srcset($photo, [800, 1200, 1600, 2000]) }}" sizes="100vw" alt="" fetchpriority="high" decoding="async">
                @else
                    <img data-src="{{ img_url($photo, 1600) }}" data-srcset="{{ img_srcset($photo, [800, 1200, 1600, 2000]) }}" sizes="100vw" alt="" decoding="async">
                @endif
            </div>
        @endforeach
    </div>
    <div class="hero-veil"></div>

    <div class="container-xxl">
        <div class="hero-content">
            {{ t('home.hero.eyebrow', [], 'p', 'eyebrow eyebrow-light') }}
            <h1 class="hero-title" id="heroTitle">{{ t('home.hero.title') }}</h1>
            {{ t('home.hero.lead', ['hotel' => config('hotel.name')], 'p', 'hero-lead') }}
            <div class="hero-actions">
                <a href="{{ route('booking') }}" class="btn btn-cream btn-lg"><i class="bi bi-calendar2-check"></i> {{ t('home.hero.book') }}</a>
                <a href="{{ route('restaurant') }}" class="btn btn-outline-light-lux btn-lg"><i class="bi bi-cup-hot"></i> {{ t('home.hero.restaurant') }}</a>
            </div>
        </div>
    </div>

    <div class="hero-dots" role="group" {{ ta('aria-label', 'home.hero.slides') }}>
        @foreach(config('hotel.images.hero') as $i => $photo)
            <button type="button" class="hero-dot {{ $i === 0 ? 'is-active' : '' }}" aria-label="{{ $i + 1 }}"></button>
        @endforeach
    </div>
</section>

{{-- Availability search (existing feature, restyled) --}}
<div class="booking-bar-wrap">
    <div class="container-xxl">
        <form action="{{ route('search') }}" class="booking-bar needs-validation" novalidate data-reveal>
            <div class="row g-3 g-lg-4 align-items-end">
                <div class="col-6 col-lg-3">
                    <label class="form-label" for="hb-in">{{ t('form.check_in') }}</label>
                    <input type="date" id="hb-in" name="check_in" class="form-control" data-checkin min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-6 col-lg-3">
                    <label class="form-label" for="hb-out">{{ t('form.check_out') }}</label>
                    <input type="date" id="hb-out" name="check_out" class="form-control" data-checkout value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label" for="hb-guests">{{ t('form.guests') }}</label>
                    <select id="hb-guests" name="guests" class="form-select" required>
                        @for($g = 1; $g <= 6; $g++)
                            <option value="{{ $g }}" @selected($g === 2)>{{ $g }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-6 col-lg-4">
                    <button type="submit" class="btn btn-wine w-100 btn-lg"><i class="bi bi-search"></i> {{ t('home.search.submit') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('content')

{{-- Introduction --}}
<section class="section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                <div class="editorial-media">
                    <div class="media-main">
                        <img src="{{ img_url(config('hotel.images.about'), 900) }}" srcset="{{ img_srcset(config('hotel.images.about'), [480, 800, 1200]) }}"
                             sizes="(min-width: 992px) 45vw, 100vw" {{ ta('alt', 'home.intro.img_alt') }} loading="lazy" decoding="async" width="900" height="1125">
                    </div>
                    <div class="media-badge">
                        <strong>{{ $stats['rooms'] }}</strong>
                        {{ t('home.intro.badge') }}
                    </div>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <div data-reveal>
                    {{ t('home.intro.eyebrow', [], 'p', 'eyebrow') }}
                    {{ t('home.intro.title', [], 'h2', 'section-title') }}
                    <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                    {{ t('home.intro.p1', ['hotel' => config('hotel.name')], 'p', 'lead-text') }}
                    {{ t('home.intro.p2', [], 'p', 'text-muted') }}
                    <a href="{{ route('about') }}" class="link-arrow mt-2">{{ t('home.intro.more') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
                </div>
                <div class="stat-row" data-reveal data-reveal-delay="1">
                    <div><div class="stat-value">{{ $stats['room_types'] }}</div><div class="stat-label">{{ t('stats.room_types') }}</div></div>
                    <div><div class="stat-value">{{ $stats['rooms'] }}</div><div class="stat-label">{{ t('stats.rooms') }}</div></div>
                    <div><div class="stat-value">{{ $stats['dishes'] }}</div><div class="stat-label">{{ t('stats.dishes') }}</div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured rooms --}}
<section class="section section-sand">
    <div class="container-xxl">
        <x-section-heading eyebrow="home.rooms.eyebrow" title="home.rooms.title" text="home.rooms.text" />
        <div class="row g-4">
            @foreach($roomTypes as $type)
                <div class="col-md-6 col-lg-4"><x-room-card :room="$type" /></div>
            @endforeach
        </div>
        <div class="text-center mt-5" data-reveal>
            <a href="{{ route('rooms.index') }}" class="btn btn-outline-wine">{{ t('home.rooms.all') }}</a>
        </div>
    </div>
</section>

{{-- Restaurant highlight --}}
<section class="section section-wine overflow-hidden">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-reveal>
                {{ t('home.dining.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('home.dining.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true" style="color:var(--beige)"><span></span><i style="border-color:var(--beige)"></i><span></span></span>
                {{ t('home.dining.text', [], 'p', 'mb-4') }}
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('restaurant') }}" class="btn btn-cream">{{ t('home.dining.menu') }}</a>
                    <a href="{{ route('booking', ['tab' => 'table']) }}" class="btn btn-outline-light-lux">{{ t('nav.reserve_table') }}</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @foreach($featuredDishes->take(2) as $i => $dish)
                        <div class="col-6" data-reveal data-reveal-delay="{{ $i + 1 }}">
                            <a href="{{ route('restaurant') }}" class="featured-dish">
                                @if($dish->image_url)
                                    <img src="{{ img_url($dish->image_url, 600) }}" srcset="{{ img_srcset($dish->image_url, [400, 600, 900]) }}" sizes="(min-width: 992px) 28vw, 50vw"
                                         {{ tm_attr('alt', $dish, 'name') }} loading="lazy" decoding="async" width="600" height="800">
                                @endif
                                <div class="featured-dish-body">
                                    {{ tm($dish, 'name', 'h3') }}
                                    <span class="price">{{ money($dish->price) }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if($featuredDishes->count() > 2)
            <div class="row g-4 mt-4">
                @foreach($featuredDishes->slice(2) as $dish)
                    <div class="col-md-6" data-reveal>
                        <div class="d-flex justify-content-between align-items-baseline border-bottom pb-3" style="border-color:rgba(216,195,165,.2)!important">
                            {{ tm($dish, 'name', 'h3', 'h4 mb-0') }}
                            <span class="text-nowrap" style="color:var(--beige);font-family:var(--font-head);font-size:1.3rem">{{ money($dish->price) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- Services overview --}}
<section class="section">
    <div class="container-xxl">
        <x-section-heading eyebrow="home.services.eyebrow" title="home.services.title" text="home.services.text" />
        <div class="services-strip" data-reveal>
            @foreach(array_slice(config('hotel.services'), 0, 6, true) as $key => $icon)
                <div><i class="bi {{ $icon }}"></i>{{ t("service.$key.title") }}</div>
            @endforeach
        </div>
        <div class="text-center mt-5" data-reveal>
            <a href="{{ route('services') }}" class="link-arrow">{{ t('home.services.all') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
        </div>
    </div>
</section>

{{-- Gallery teaser --}}
<section class="section section-white pt-0">
    <div class="container-xxl">
        <x-section-heading eyebrow="home.gallery.eyebrow" title="home.gallery.title" />
        <div class="gallery-grid" data-reveal>
            @foreach(array_slice(config('hotel.gallery'), 0, 6) as $i => [$photo, $cat, $caption])
                <a href="{{ route('gallery') }}" class="gallery-item {{ $i === 0 ? 'is-wide is-tall' : ($i === 3 ? 'is-wide' : '') }}">
                    <img src="{{ img_url($photo, $i === 0 ? 1000 : 600) }}" {{ ta('alt', $caption) }} loading="lazy" decoding="async">
                    <span class="gallery-caption">{{ t($caption) }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Call to action --}}
<section class="cta-band">
    <img src="{{ img_url(config('hotel.images.booking'), 1600) }}" alt="" loading="lazy" decoding="async">
    <div class="container-xxl">
        <div class="row align-items-center g-4">
            <div class="col-lg-8" data-reveal>
                {{ t('home.cta.eyebrow', [], 'p', 'eyebrow eyebrow-light') }}
                {{ t('home.cta.title', [], 'h2') }}
                {{ t('home.cta.text', [], 'p', 'mb-0 opacity-75') }}
            </div>
            <div class="col-lg-4 text-lg-end" data-reveal data-reveal-delay="1">
                <a href="{{ route('booking') }}" class="btn btn-cream btn-lg">{{ t('nav.book_now') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
