@php
    $locale = app()->getLocale();
    $dir = locale_dir($locale);
    $hotel = config('hotel.name');
    $titleKey = trim($__env->yieldContent('title', 'meta.home.title'));
    $titleParams = json_decode($__env->yieldContent('title_params', '{}'), true) ?: [];
    $descKey = trim($__env->yieldContent('description', 'meta.home.description'));
    $headerMode = trim($__env->yieldContent('header', 'transparent'));
    $ogImage = img_url(trim($__env->yieldContent('og_image', config('hotel.images.hero.0'))), 1200);
    $ogLocales = ['ar' => 'ar_AR', 'en' => 'en_US', 'fa' => 'fa_IR'];
    $pageUrl = url()->current();
    $noindex = trim($__env->yieldContent('noindex', ''));
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>document.documentElement.classList.add('js');</script>

    {{ t($titleKey, $titleParams + ['hotel' => $hotel], 'title') }}
    <meta name="description" {{ ta('content', $descKey) }}>
    <meta name="theme-color" content="#42121D">
    @if($noindex)<meta name="robots" content="noindex, nofollow">@endif

    {{-- Multilingual SEO --}}
    <link rel="canonical" href="{{ $pageUrl }}?lang={{ $locale }}">
    @foreach(locales() as $code => $l)
        <link rel="alternate" hreflang="{{ $l['hreflang'] }}" href="{{ $pageUrl }}?lang={{ $code }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ $pageUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $hotel }}">
    <meta property="og:title" {{ ta('content', $titleKey) }}>
    <meta property="og:description" {{ ta('content', $descKey) }}>
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:locale" content="{{ $ogLocales[$locale] }}">
    @foreach($ogLocales as $code => $og)@if($code !== $locale)<meta property="og:locale:alternate" content="{{ $og }}">@endif @endforeach
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="stylesheet" id="font-{{ $locale }}" href="https://fonts.googleapis.com/css2?{{ config('hotel.fonts.' . $locale) }}&display=swap">

    <link rel="stylesheet" id="bs-css" href="{{ asset('vendor/bootstrap/bootstrap' . ($dir === 'rtl' ? '.rtl' : '') . '.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ @filemtime(public_path('css/theme.css')) }}">
    @stack('styles')

    @php
        $ssConfig = [
            'locale'  => $locale,
            'locales' => collect(locales())->map(fn ($l) => ['dir' => $l['dir']]),
            'fonts'   => collect(config('hotel.fonts'))->map(fn ($f) => "https://fonts.googleapis.com/css2?{$f}&display=swap"),
            'dict'    => url('/i18n') . '/{locale}.json?v=' . \App\Http\Controllers\LocaleController::version(),
            'css'     => ['ltr' => asset('vendor/bootstrap/bootstrap.min.css'), 'rtl' => asset('vendor/bootstrap/bootstrap.rtl.min.css')],
        ];
    @endphp
    <script>window.SS_CONFIG = @json($ssConfig);</script>
    @stack('head')
</head>
<body class="page-{{ str_replace('.', '-', Route::currentRouteName() ?? 'default') }} header-{{ $headerMode }}">
<a class="skip-link" href="#main">{{ t('nav.skip') }}</a>

@include('partials.header', ['headerMode' => $headerMode])

@yield('hero')

<main id="main" tabindex="-1">
    @include('partials.flash')
    @yield('content')
</main>

@include('partials.footer')

<button type="button" class="back-to-top" id="backToTop" {{ ta('aria-label', 'nav.back_to_top') }}><i class="bi bi-arrow-up"></i></button>

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}" defer></script>
@stack('scripts')
</body>
</html>
