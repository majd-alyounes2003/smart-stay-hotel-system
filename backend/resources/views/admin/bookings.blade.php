@extends('layouts.app')
@section('title', 'meta.admin_bookings.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head"><div>{{ t('admin.bookings.title', [], 'h1') }}{{ t('admin.bookings.text', [], 'p') }}</div></div>

    <form class="row g-2 mb-4" role="search">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" maxlength="100" class="form-control" {{ ta(['placeholder' => 'admin.bookings.search', 'aria-label' => 'admin.bookings.search']) }}></div>
        <div class="col-md-4">
            <select name="status" class="form-select" {{ ta('aria-label', 'common.status') }}>
                <option value="" data-i18n="{{ 'admin.bookings.all_statuses' }}">{{ __('admin.bookings.all_statuses') }}</option>
                @foreach(\App\Models\Booking::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key) data-i18n="{{ $label }}">{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-outline-wine w-100"><i class="bi bi-funnel"></i> {{ t('common.filter') }}</button></div>
    </form>

    <div class="card-lux">
        <div class="table-responsive">
            <table class="table table-lux">
                <thead><tr><th>{{ t('common.code') }}</th><th>{{ t('admin.col.guest') }}</th><th>{{ t('admin.col.room') }}</th><th>{{ t('form.check_in') }}</th><th>{{ t('form.check_out') }}</th><th>{{ t('common.status') }}</th><th>{{ t('folio.total') }}</th><th></th></tr></thead>
                <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td><a href="{{ route('admin.bookings.show', $b) }}" dir="ltr">{{ $b->code }}</a></td>
                        <td>{{ $b->user->name }}</td>
                        <td>{{ $b->room->number }} <small class="text-muted">{{ tm($b->room->roomType, 'name') }}</small></td>
                        <td dir="ltr" class="small">{{ $b->check_in->format('Y-m-d') }}</td>
                        <td dir="ltr" class="small">{{ $b->check_out->format('Y-m-d') }}</td>
                        <td>@include('partials.status-badge', ['status' => $b->status, 'map' => \App\Models\Booking::STATUSES])</td>
                        <td class="text-nowrap">{{ money($b->folio_total, 2) }}</td>
                        <td class="text-end">
                            @if($b->status === 'confirmed')
                                <form method="POST" action="{{ route('admin.bookings.checkin', $b) }}">@csrf<button class="btn btn-sm btn-wine">{{ t('admin.check_in') }}</button></form>
                            @elseif($b->status === 'checked_in')
                                <form method="POST" action="{{ route('admin.bookings.checkout', $b) }}" {{ confirm_attrs('admin.check_out_confirm', ['total' => money($b->folio_total, 2)]) }}>@csrf<button class="btn btn-sm btn-outline-wine">{{ t('admin.check_out') }}</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-5">{{ t('admin.bookings.none') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $bookings->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
