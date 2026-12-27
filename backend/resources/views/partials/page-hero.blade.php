{{-- Banner of inner pages: background photo, burgundy veil, title and breadcrumb --}}
<section class="page-hero {{ $compact ?? false ? 'is-compact' : '' }}">
    <img class="page-hero-img" src="{{ img_url($image, 1600) }}" srcset="{{ img_srcset($image) }}" sizes="100vw"
         alt="" fetchpriority="high" decoding="async">
    <div class="page-hero-veil"></div>
    <div class="container-xxl page-hero-content">
        @isset($eyebrow){{ t($eyebrow, [], 'p', 'eyebrow eyebrow-light') }}@endisset
        @if(isset($titleText))
            <h1 class="page-hero-title">{{ $titleText }}</h1>
        @else
            {{ t($title, $titleParams ?? [], 'h1', 'page-hero-title') }}
        @endif
        @isset($subtitle){{ t($subtitle, [], 'p', 'page-hero-sub') }}@endisset
        <nav class="crumbs" {{ ta('aria-label', 'nav.breadcrumb') }}>
            <a href="{{ route('home') }}">{{ t('nav.home') }}</a>
            <i class="bi bi-chevron-right flip-rtl" aria-hidden="true"></i>
            @isset($parent)
                <a href="{{ route($parent[0]) }}">{{ t($parent[1]) }}</a>
                <i class="bi bi-chevron-right flip-rtl" aria-hidden="true"></i>
            @endisset
            <span aria-current="page">{{ $crumb ?? t($title) }}</span>
        </nav>
    </div>
</section>
