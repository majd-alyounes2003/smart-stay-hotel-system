@php
    $c = config('hotel.contact');
    $social = config('hotel.social');
    $socialIcons = ['instagram' => 'bi-instagram', 'facebook' => 'bi-facebook', 'x' => 'bi-twitter-x', 'tiktok' => 'bi-tiktok', 'whatsapp' => 'bi-whatsapp'];
@endphp
<footer class="site-footer">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="brand brand-light mb-3" href="{{ route('home') }}">
                    <span class="brand-mark" aria-hidden="true">S</span>
                    <span class="brand-text">
                        <span class="brand-name">{{ config('hotel.name') }}</span>
                        {{ t('brand.tagline', [], 'span', 'brand-tag') }}
                    </span>
                </a>
                {{ t('footer.about', [], 'p', 'footer-text') }}
                @if($social)
                    <ul class="social-links" {{ ta('aria-label', 'footer.follow') }}>
                        @foreach($social as $network => $url)
                            <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}"><i class="bi {{ $socialIcons[$network] ?? 'bi-link-45deg' }}"></i></a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="col-6 col-lg-2">
                {{ t('footer.explore', [], 'h2', 'footer-title') }}
                <ul class="footer-links">
                    <li><a href="{{ route('about') }}">{{ t('nav.about') }}</a></li>
                    <li><a href="{{ route('rooms.index') }}">{{ t('nav.rooms') }}</a></li>
                    <li><a href="{{ route('restaurant') }}">{{ t('nav.restaurant') }}</a></li>
                    <li><a href="{{ route('gallery') }}">{{ t('nav.gallery') }}</a></li>
                    <li><a href="{{ route('services') }}">{{ t('nav.services') }}</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                {{ t('footer.guests', [], 'h2', 'footer-title') }}
                <ul class="footer-links">
                    <li><a href="{{ route('booking') }}">{{ t('nav.book_room') }}</a></li>
                    <li><a href="{{ route('booking', ['tab' => 'table']) }}">{{ t('nav.reserve_table') }}</a></li>
                    <li><a href="{{ route('menu') }}">{{ t('nav.order_food') }}</a></li>
                    @auth
                        <li><a href="{{ route('bookings.index') }}">{{ t('nav.my_bookings') }}</a></li>
                    @else
                        <li><a href="{{ route('login') }}">{{ t('nav.login') }}</a></li>
                    @endauth
                    <li><a href="{{ route('contact') }}">{{ t('nav.contact') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                {{ t('footer.contact', [], 'h2', 'footer-title') }}
                <ul class="footer-contact">
                    <li><i class="bi bi-geo-alt"></i> {{ tmap(config('hotel.address')) }}</li>
                    <li><i class="bi bi-telephone"></i> <a href="tel:{{ preg_replace('/[^\d+]/', '', $c['phone']) }}" dir="ltr">{{ $c['phone'] }}</a></li>
                    <li><i class="bi bi-envelope"></i> <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></li>
                    <li><i class="bi bi-clock"></i> {{ t('footer.times', ['in' => config('hotel.check_in_time'), 'out' => config('hotel.check_out_time')]) }}</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© {{ date('Y') }} {{ config('hotel.name') }} · {{ t('footer.rights') }}</span>
            <span class="footer-langs">
                @foreach(locales() as $code => $l)
                    <a href="{{ route('locale.switch', $code) }}" data-locale="{{ $code }}" lang="{{ $code }}">{{ $l['label'] }}</a>
                @endforeach
            </span>
        </div>
    </div>
</footer>
