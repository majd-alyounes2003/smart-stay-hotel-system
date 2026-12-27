@extends('layouts.app')
@section('title', 'meta.about.title')
@section('description', 'meta.about.description')
@section('og_image', config('hotel.images.about'))

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.about'), 'eyebrow' => 'about.eyebrow', 'title' => 'about.title', 'subtitle' => 'about.subtitle'])
@endsection

@section('content')
{{-- Story --}}
<section class="section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 order-lg-2" data-reveal>
                <div class="editorial-media">
                    <div class="media-main">
                        <img src="{{ img_url(config('hotel.images.about_detail'), 900) }}" srcset="{{ img_srcset(config('hotel.images.about_detail'), [480, 800, 1200]) }}"
                             sizes="(min-width: 992px) 45vw, 100vw" {{ ta('alt', 'about.story.img_alt') }} loading="lazy" decoding="async" width="900" height="1125">
                    </div>
                    <div class="media-badge"><strong>{{ $stats['room_types'] }}</strong>{{ t('stats.room_types') }}</div>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1 pe-lg-5" data-reveal>
                {{ t('about.story.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('about.story.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                {{ t('about.story.p1', ['hotel' => config('hotel.name')], 'p', 'lead-text drop-cap') }}
                {{ t('about.story.p2', [], 'p', 'text-muted') }}
                {{ t('about.story.p3', [], 'p', 'text-muted') }}
            </div>
        </div>
    </div>
</section>

{{-- Mission & philosophy --}}
<section class="section section-wine">
    <div class="container-xxl">
        <x-section-heading eyebrow="about.mission.eyebrow" title="about.mission.title" text="about.mission.text" light />
        <div class="row g-4">
            @foreach([['bi-heart', 'warmth'], ['bi-gem', 'detail'], ['bi-lightning-charge', 'ease'], ['bi-shield-check', 'care']] as $i => [$icon, $key])
                <div class="col-md-6 col-lg-3" data-reveal data-reveal-delay="{{ $i % 3 }}">
                    <div class="feature">
                        <span class="feature-icon"><i class="bi {{ $icon }}"></i></span>
                        {{ t("about.values.$key.title", [], 'h3') }}
                        {{ t("about.values.$key.text", [], 'p') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Promise / how a stay works --}}
<section class="section">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-reveal>
                {{ t('about.promise.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('about.promise.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                {{ t('about.promise.text', [], 'p', 'text-muted') }}
            </div>
            <div class="col-lg-7">
                <ol class="list-unstyled m-0">
                    @foreach(['book', 'arrive', 'dine', 'depart'] as $n => $step)
                        <li class="d-flex gap-4 py-4 {{ ! $loop->last ? 'border-bottom' : '' }}" data-reveal>
                            <span class="stat-row p-0 m-0 border-0 d-block"><span class="stat-value">0{{ $n + 1 }}</span></span>
                            <div>
                                {{ t("about.steps.$step.title", [], 'h3', 'h4 mb-1') }}
                                {{ t("about.steps.$step.text", [], 'p', 'text-muted mb-0') }}
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <img src="{{ img_url(config('hotel.images.restaurant_alt'), 1600) }}" alt="" loading="lazy" decoding="async">
    <div class="container-xxl">
        <div class="row align-items-center g-4">
            <div class="col-lg-8" data-reveal>
                {{ t('about.cta.title', [], 'h2') }}
                {{ t('about.cta.text', [], 'p', 'mb-0 opacity-75') }}
            </div>
            <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-3 justify-content-lg-end" data-reveal>
                <a href="{{ route('rooms.index') }}" class="btn btn-cream">{{ t('nav.rooms') }}</a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light-lux">{{ t('nav.contact') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
