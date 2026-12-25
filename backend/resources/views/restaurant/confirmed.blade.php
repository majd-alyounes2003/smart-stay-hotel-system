@extends('layouts.app')
@section('title', 'meta.reservation.title')
@section('description', 'meta.booking.description')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<section class="section">
    <div class="container-xxl" style="max-width:760px">
        <div class="form-panel text-center" data-reveal>
            <span class="feature-icon mx-auto" style="width:76px;height:76px;font-size:2rem;background:var(--wine);color:var(--cream)"><i class="bi bi-check2"></i></span>
            {{ t('reservation.thanks', ['name' => $reservation->name], 'h1', 'h2 mb-2') }}
            {{ t('reservation.received', [], 'p', 'text-muted mb-4') }}
            <p class="mb-1 text-muted small">{{ t('reservation.code') }}</p>
            <p class="booking-code mb-4">{{ $reservation->code }}</p>
            <table class="table table-lux text-start mb-4">
                <tbody>
                    <tr><th>{{ t('form.date') }}</th><td dir="ltr" class="text-end">{{ $reservation->date->format('Y-m-d') }}</td></tr>
                    <tr><th>{{ t('form.time') }}</th><td dir="ltr" class="text-end">{{ $reservation->time }}</td></tr>
                    <tr><th>{{ t('form.party_size') }}</th><td class="text-end">{{ $reservation->party_size }}</td></tr>
                    <tr><th>{{ t('common.status') }}</th><td class="text-end"><span class="badge-soft badge-warning">{{ t(\App\Models\TableReservation::STATUSES[$reservation->status]) }}</span></td></tr>
                </tbody>
            </table>
            {{ t('reservation.next', ['phone' => $reservation->phone], 'p', 'small text-muted') }}
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                <a href="{{ route('restaurant') }}" class="btn btn-wine">{{ t('home.dining.menu') }}</a>
                <a href="{{ route('home') }}" class="btn btn-outline-wine">{{ t('nav.home') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
