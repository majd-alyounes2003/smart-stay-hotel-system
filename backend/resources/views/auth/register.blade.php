@extends('layouts.app')
@section('title', 'meta.register.title')
@section('description', 'meta.home.description')
@section('header', 'solid')
@section('noindex', '1')
@section('inline_errors', '1')

@section('content')
<div class="auth-wrap">
    <div class="auth-visual">
        <img src="{{ img_url(config('hotel.images.booking'), 1200) }}" alt="" decoding="async">
        <div class="auth-visual-text">
            {{ t('auth.visual.title', [], 'h2') }}
            {{ t('auth.visual.text', [], 'p', 'opacity-75 mb-0') }}
        </div>
    </div>
    <div class="auth-form">
        <div class="auth-form-inner" style="max-width:560px">
            {{ t('auth.register.eyebrow', [], 'p', 'eyebrow') }}
            {{ t('auth.register.title', [], 'h1', 'h2 mb-4') }}
            <form method="POST" action="{{ route('register') }}" class="needs-validation" novalidate>
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="r-name">{{ t('form.full_name') }}</label>
                        <input id="r-name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required maxlength="100" autocomplete="name">
                        <div class="invalid-feedback">@error('name'){{ $message }}@else{{ t('validation_client.name') }}@enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="r-phone">{{ t('form.phone_optional') }}</label>
                        <input type="tel" id="r-phone" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" maxlength="20" pattern="[0-9\s\+\(\)\-]{6,20}" autocomplete="tel">
                        <div class="invalid-feedback">@error('phone'){{ $message }}@else{{ t('validation_client.phone') }}@enderror</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="r-email">{{ t('form.email') }}</label>
                        <input type="email" id="r-email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required maxlength="150" autocomplete="email">
                        <div class="invalid-feedback">@error('email'){{ $message }}@else{{ t('validation_client.email') }}@enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="r-password">{{ t('form.password_min') }}</label>
                        <input type="password" id="r-password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                        <div class="invalid-feedback">@error('password'){{ $message }}@else{{ t('validation_client.password') }}@enderror</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="r-password2">{{ t('form.password_confirm') }}</label>
                        <input type="password" id="r-password2" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                        <div class="invalid-feedback">{{ t('validation_client.required') }}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="r-allergies">{{ t('form.allergies') }}</label>
                        <input id="r-allergies" name="allergies" value="{{ old('allergies') }}" class="form-control" maxlength="255" {{ ta('placeholder', 'form.allergies_hint') }}>
                        <div class="form-text">{{ t('form.allergies_help') }}</div>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-wine btn-lg w-100">{{ t('auth.register.submit') }}</button>
                    </div>
                </div>
            </form>
            <p class="text-center mt-4 mb-0">{{ t('auth.have_account') }} <a href="{{ route('login') }}" class="fw-semibold">{{ t('auth.login_now') }}</a></p>
        </div>
    </div>
</div>
@endsection
