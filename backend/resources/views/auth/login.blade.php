@extends('layouts.app')
@section('title', 'meta.login.title')
@section('description', 'meta.home.description')
@section('header', 'solid')
@section('noindex', '1')
@section('inline_errors', '1')

@section('content')
<div class="auth-wrap">
    <div class="auth-visual">
        <img src="{{ img_url(config('hotel.images.auth'), 1200) }}" alt="" decoding="async">
        <div class="auth-visual-text">
            {{ t('auth.visual.title', [], 'h2') }}
            {{ t('auth.visual.text', [], 'p', 'opacity-75 mb-0') }}
        </div>
    </div>
    <div class="auth-form">
        <div class="auth-form-inner">
            {{ t('auth.login.eyebrow', [], 'p', 'eyebrow') }}
            {{ t('auth.login.title', [], 'h1', 'h2 mb-4') }}
            <form method="POST" action="{{ route('login') }}" class="needs-validation" novalidate>
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="l-email">{{ t('form.email') }}</label>
                    <input type="email" id="l-email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                    <div class="invalid-feedback">@error('email'){{ $message }}@else{{ t('validation_client.email') }}@enderror</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="l-password">{{ t('form.password') }}</label>
                    <input type="password" id="l-password" name="password" class="form-control" required autocomplete="current-password">
                    <div class="invalid-feedback">{{ t('validation_client.required') }}</div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">{{ t('auth.remember') }}</label>
                </div>
                <button type="submit" class="btn btn-wine btn-lg w-100">{{ t('auth.login.submit') }}</button>
            </form>
            <p class="text-center mt-4 mb-0">{{ t('auth.no_account') }} <a href="{{ route('register') }}" class="fw-semibold">{{ t('auth.register_now') }}</a></p>

            @if(app()->environment('local', 'testing'))
                <div class="alert-lux alert-info-lux mt-4 small">
                    <i class="bi bi-info-circle text-wine"></i>
                    <div>
                        <strong>{{ t('auth.demo.title') }}</strong> {{ t('auth.demo.password') }}<br>
                        <span dir="ltr">admin@smartstay.test · reception@smartstay.test · chef@smartstay.test · guest@smartstay.test</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
