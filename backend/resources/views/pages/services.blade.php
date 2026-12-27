@extends('layouts.app')
@section('title', 'meta.services.title')
@section('description', 'meta.services.description')
@section('og_image', config('hotel.images.services'))

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.services'), 'eyebrow' => 'services.eyebrow', 'title' => 'services.title', 'subtitle' => 'services.subtitle'])
@endsection

@section('content')
<section class="section">
    <div class="container-xxl">
        <x-section-heading eyebrow="services.list.eyebrow" title="services.list.title" text="services.list.text" />
        <div class="row g-4">
            @foreach($services as $key => $icon)
                <div class="col-md-6 col-lg-4" data-reveal data-reveal-delay="{{ $loop->index % 3 }}">
                    <article class="feature">
                        <span class="feature-icon"><i class="bi {{ $icon }}"></i></span>
                        {{ t("service.$key.title", [], 'h3') }}
                        {{ t("service.$key.text", [], 'p') }}
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section-sand">
    <div class="container-xxl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6" data-reveal>
                {{ t('services.times.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('services.times.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                {{ t('services.times.text', [], 'p', 'text-muted') }}
            </div>
            <div class="col-lg-6" data-reveal>
                <div class="card-lux card-lux-body">
                    <ul class="hours-list" style="--bs-border-color:var(--line)">
                        <li style="border-color:var(--line)"><span>{{ t('services.times.check_in') }}</span><strong dir="ltr">{{ config('hotel.check_in_time') }}</strong></li>
                        <li style="border-color:var(--line)"><span>{{ t('services.times.check_out') }}</span><strong dir="ltr">{{ config('hotel.check_out_time') }}</strong></li>
                        <li style="border-color:var(--line)"><span>{{ t('services.times.restaurant') }}</span><strong dir="ltr">{{ config('hotel.restaurant.opens') }} – {{ config('hotel.restaurant.closes') }}</strong></li>
                    </ul>
                    <a href="{{ route('contact') }}" class="link-arrow mt-3">{{ t('services.times.ask') }} <i class="bi bi-arrow-right flip-rtl"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
