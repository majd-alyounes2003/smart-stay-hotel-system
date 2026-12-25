@extends('layouts.app')
@section('title', 'meta.contact.title')
@section('description', 'meta.contact.description')
@section('og_image', config('hotel.images.contact'))
@section('inline_errors', '1')

@section('hero')
    @include('partials.page-hero', ['image' => config('hotel.images.contact'), 'eyebrow' => 'contact.eyebrow', 'title' => 'contact.title', 'subtitle' => 'contact.subtitle', 'compact' => true])
@endsection

@section('content')
@php
    $c = config('hotel.contact');
    $d = 0.006;
    $bbox = implode(',', [$c['lng'] - $d, $c['lat'] - $d / 1.6, $c['lng'] + $d, $c['lat'] + $d / 1.6]);
    $user = auth()->user();
@endphp
<section class="section">
    <div class="container-xxl">
        <div class="row g-5">
            <div class="col-lg-5" data-reveal>
                {{ t('contact.info.eyebrow', [], 'p', 'eyebrow') }}
                {{ t('contact.info.title', [], 'h2', 'section-title') }}
                <span class="ornament" aria-hidden="true"><span></span><i></i><span></span></span>
                {{ t('contact.info.text', [], 'p', 'text-muted mb-4') }}
                <ul class="contact-list">
                    <li><span class="ci"><i class="bi bi-geo-alt"></i></span><div><small>{{ t('contact.address') }}</small>{{ tmap(config('hotel.address')) }}</div></li>
                    <li><span class="ci"><i class="bi bi-telephone"></i></span><div><small>{{ t('contact.phone') }}</small><a href="tel:{{ preg_replace('/[^\d+]/', '', $c['phone']) }}" dir="ltr">{{ $c['phone'] }}</a></div></li>
                    <li><span class="ci"><i class="bi bi-envelope"></i></span><div><small>{{ t('contact.email') }}</small><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></div></li>
                    <li><span class="ci"><i class="bi bi-calendar2-check"></i></span><div><small>{{ t('contact.reservations') }}</small><a href="mailto:{{ $c['reservations'] }}">{{ $c['reservations'] }}</a></div></li>
                    @if($c['whatsapp'])
                        <li><span class="ci"><i class="bi bi-whatsapp"></i></span><div><small>WhatsApp</small><a href="{{ config('hotel.social.whatsapp') }}" target="_blank" rel="noopener" dir="ltr">{{ $c['whatsapp'] }}</a></div></li>
                    @endif
                </ul>
                @if(config('hotel.social'))
                    <div class="mt-4">
                        <small class="d-block text-muted mb-2">{{ t('footer.follow') }}</small>
                        <ul class="social-links" style="--x:1">
                            @foreach(config('hotel.social') as $network => $url)
                                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($network) }}" style="color:var(--wine);border-color:var(--line)"><i class="bi bi-{{ $network === 'x' ? 'twitter-x' : $network }}"></i></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="col-lg-7" data-reveal data-reveal-delay="1">
                <form method="POST" action="{{ route('contact.store') }}" class="form-panel needs-validation" novalidate>
                    @csrf
                    {{ t('contact.form.title', [], 'h2', 'h3 mb-1') }}
                    {{ t('contact.form.text', [], 'p', 'text-muted mb-4') }}
                    <div class="hp-field" aria-hidden="true"><label for="c-website">Website</label><input type="text" id="c-website" name="website" tabindex="-1" autocomplete="off"></div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="c-name">{{ t('form.name') }}</label>
                            <input type="text" id="c-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user?->name) }}" required minlength="2" maxlength="100" autocomplete="name">
                            <div class="invalid-feedback">@error('name'){{ $message }}@else{{ t('validation_client.name') }}@enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="c-email">{{ t('form.email') }}</label>
                            <input type="email" id="c-email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user?->email) }}" required maxlength="150" autocomplete="email">
                            <div class="invalid-feedback">@error('email'){{ $message }}@else{{ t('validation_client.email') }}@enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="c-phone">{{ t('form.phone_optional') }}</label>
                            <input type="tel" id="c-phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user?->phone) }}" maxlength="30" pattern="[0-9\s\+\(\)\-]{6,30}" autocomplete="tel">
                            <div class="invalid-feedback">@error('phone'){{ $message }}@else{{ t('validation_client.phone') }}@enderror</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="c-subject">{{ t('form.subject') }}</label>
                            <input type="text" id="c-subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" required minlength="3" maxlength="150">
                            <div class="invalid-feedback">@error('subject'){{ $message }}@else{{ t('validation_client.required') }}@enderror</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="c-message">{{ t('form.message') }}</label>
                            <textarea id="c-message" name="message" rows="5" class="form-control @error('message') is-invalid @enderror" required minlength="10" maxlength="2000">{{ old('message') }}</textarea>
                            <div class="invalid-feedback">@error('message'){{ $message }}@else{{ t('validation_client.message') }}@enderror</div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-wine btn-lg"><i class="bi bi-send"></i> {{ t('contact.form.send') }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="section pt-0">
    <div class="container-xxl" data-reveal>
        <div class="map-frame">
            <iframe src="https://www.openstreetmap.org/export/embed.html?bbox={{ $bbox }}&layer=mapnik&marker={{ $c['lat'] }},{{ $c['lng'] }}"
                    loading="lazy" referrerpolicy="no-referrer" {{ ta('title', 'contact.map') }}></iframe>
        </div>
        <div class="text-center mt-3">
            <a class="link-arrow" target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat={{ $c['lat'] }}&mlon={{ $c['lng'] }}#map=17/{{ $c['lat'] }}/{{ $c['lng'] }}">{{ t('contact.directions') }} <i class="bi bi-box-arrow-up-right"></i></a>
        </div>
    </div>
</section>
@endsection
