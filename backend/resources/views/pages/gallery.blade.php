@extends('layouts.app')
@section('title', 'meta.gallery.title')
@section('description', 'meta.gallery.description')
@section('og_image', config('hotel.images.gallery_banner'))

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.gallery_banner'), 'eyebrow' => 'gallery.eyebrow', 'title' => 'gallery.title', 'subtitle' => 'gallery.subtitle'])
@endsection

@section('content')
@php $icons = ['hotel' => 'bi-building', 'rooms' => 'bi-door-open', 'restaurant' => 'bi-cup-hot', 'food' => 'bi-egg-fried']; @endphp
<section class="section">
    <div class="container-xxl">
        <div class="gallery-filters" role="group" {{ ta('aria-label', 'gallery.filter') }}>
            <button type="button" class="active" data-filter="all" aria-pressed="true">{{ t('gallery.cat.all') }}</button>
            @foreach(array_keys($icons) as $cat)
                <button type="button" data-filter="{{ $cat }}" aria-pressed="false">{{ t("gallery.cat.$cat") }}</button>
            @endforeach
        </div>

        <div class="gallery-grid">
            @foreach($images as $i => [$photo, $cat, $caption])
                <button type="button" class="gallery-item {{ in_array($i % 6, [0]) ? 'is-tall' : '' }} {{ in_array($i % 6, [3]) ? 'is-wide' : '' }}"
                        data-lightbox data-category="{{ $cat }}" data-full="{{ img_url($photo, 1800, 80) }}">
                    <img src="{{ img_url($photo, 700) }}" srcset="{{ img_srcset($photo, [400, 700, 1000]) }}" sizes="(min-width: 992px) 25vw, (min-width: 576px) 33vw, 50vw"
                         {{ ta('alt', $caption) }} loading="lazy" decoding="async">
                    <span class="gallery-caption"><i class="bi {{ $icons[$cat] }}"></i>{{ t($caption) }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-hidden="true" {{ ta('aria-label', 'gallery.viewer') }}>
    <span class="lightbox-count"></span>
    <button type="button" class="lightbox-btn lightbox-close" {{ ta('aria-label', 'common.close') }}><i class="bi bi-x-lg"></i></button>
    <button type="button" class="lightbox-btn lightbox-prev" {{ ta('aria-label', 'common.previous') }}><i class="bi bi-chevron-left flip-rtl"></i></button>
    <figure><img alt=""><figcaption></figcaption></figure>
    <button type="button" class="lightbox-btn lightbox-next" {{ ta('aria-label', 'common.next') }}><i class="bi bi-chevron-right flip-rtl"></i></button>
</div>
@endsection
