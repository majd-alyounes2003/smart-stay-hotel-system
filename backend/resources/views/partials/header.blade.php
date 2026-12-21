@php
    $nav = [
        ['home', 'nav.home', 'home'],
        ['about', 'nav.about', 'about'],
        ['rooms.index', 'nav.rooms', 'rooms.*'],
        ['restaurant', 'nav.restaurant', 'restaurant'],
        ['gallery', 'nav.gallery', 'gallery'],
        ['services', 'nav.services', 'services'],
        ['contact', 'nav.contact', 'contact'],
    ];
    $user = auth()->user();
@endphp
<header class="site-header is-{{ $headerMode }}" id="siteHeader">
    <nav class="navbar navbar-expand-xl" {{ ta('aria-label', 'nav.main') }}>
        <div class="container-xxl">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span class="brand-text">
                    <span class="brand-name">{{ config('hotel.name') }}</span>
                    {{ t('brand.tagline', [], 'span', 'brand-tag') }}
                </span>
            </a>

            <div class="header-tools order-xl-last">
                {{-- Language switcher: AR / EN / FA --}}
                <div class="lang-switch" role="group" {{ ta('aria-label', 'nav.language') }}>
                    @foreach(locales() as $code => $l)
                        <a href="{{ route('locale.switch', $code) }}" class="lang-btn {{ $code === app()->getLocale() ? 'active' : '' }}"
                           data-locale="{{ $code }}" lang="{{ $code }}" hreflang="{{ $code }}" title="{{ $l['label'] }}"
                           @if($code === app()->getLocale()) aria-current="true" @endif>{{ $l['short'] }}</a>
                    @endforeach
                </div>

                {{-- Account menu --}}
                <div class="dropdown">
                    <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" {{ ta('aria-label', 'nav.account') }}>
                        <i class="bi {{ $user ? 'bi-person-check' : 'bi-person' }}"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end account-menu">
                        @auth
                            <li class="dropdown-header">
                                <span class="d-block fw-semibold text-wine">{{ $user->name }}</span>
                                <small>{{ t('role.' . $user->role) }}</small>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @if($user->role === 'guest')
                                <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="bi bi-calendar2-check"></i> {{ t('nav.my_bookings') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag"></i> {{ t('nav.my_orders') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('menu') }}"><i class="bi bi-cup-hot"></i> {{ t('nav.order_food') }}</a></li>
                            @endif
                            @if(in_array($user->role, ['admin', 'receptionist']))
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> {{ t('nav.dashboard') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.bookings') }}"><i class="bi bi-journal-text"></i> {{ t('nav.admin_bookings') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.rooms') }}"><i class="bi bi-door-closed"></i> {{ t('nav.admin_rooms') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.reservations') }}"><i class="bi bi-calendar-event"></i> {{ t('nav.admin_reservations') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.messages') }}"><i class="bi bi-envelope"></i> {{ t('nav.admin_messages') }}</a></li>
                            @endif
                            @if($user->role === 'admin')
                                <li><a class="dropdown-item" href="{{ route('admin.menu') }}"><i class="bi bi-list-ul"></i> {{ t('nav.admin_menu') }}</a></li>
                            @endif
                            @if(in_array($user->role, ['admin', 'chef']))
                                <li><a class="dropdown-item" href="{{ route('kitchen.index') }}"><i class="bi bi-fire"></i> {{ t('nav.kitchen') }}</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item"><i class="bi bi-box-arrow-right"></i> {{ t('nav.logout') }}</button>
                                </form>
                            </li>
                        @else
                            <li><a class="dropdown-item" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> {{ t('nav.login') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('register') }}"><i class="bi bi-person-plus"></i> {{ t('nav.register') }}</a></li>
                        @endauth
                    </ul>
                </div>

                <a href="{{ route('booking') }}" class="btn btn-wine btn-sm d-none d-md-inline-flex">{{ t('nav.book_now') }}</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                        aria-controls="mainNav" aria-expanded="false" {{ ta('aria-label', 'nav.menu') }}>
                    <span class="toggler-bar"></span><span class="toggler-bar"></span><span class="toggler-bar"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    @foreach($nav as [$route, $key, $pattern])
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"
                               @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ t($key) }}</a>
                        </li>
                    @endforeach
                    <li class="nav-item d-md-none mt-2">
                        <a href="{{ route('booking') }}" class="btn btn-wine w-100">{{ t('nav.book_now') }}</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>
