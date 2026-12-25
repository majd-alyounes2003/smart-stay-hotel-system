@extends('layouts.app')
@section('title', 'meta.admin_reservations.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head">
        <div>{{ t('admin.reservations.title', [], 'h1') }}{{ t('admin.reservations.text', [], 'p') }}</div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.reservations') }}" class="btn btn-sm {{ request('status') ? 'btn-quiet' : 'btn-wine' }}">{{ t('admin.bookings.all_statuses') }}</a>
            @foreach(\App\Models\TableReservation::STATUSES as $key => $label)
                <a href="{{ route('admin.reservations', ['status' => $key]) }}" class="btn btn-sm {{ request('status') === $key ? 'btn-wine' : 'btn-quiet' }}">{{ t($label) }}</a>
            @endforeach
        </div>
    </div>
    <div class="card-lux">
        <div class="table-responsive">
            <table class="table table-lux">
                <thead><tr><th>{{ t('common.code') }}</th><th>{{ t('form.name') }}</th><th>{{ t('form.date') }}</th><th>{{ t('form.party_size') }}</th><th>{{ t('form.notes_optional') }}</th><th>{{ t('common.status') }}</th><th></th></tr></thead>
                <tbody>
                @forelse($reservations as $r)
                    <tr>
                        <td dir="ltr" class="fw-semibold">{{ $r->code }}</td>
                        <td>{{ $r->name }}<br><small class="text-muted" dir="ltr">{{ $r->phone }} · {{ $r->email }}</small></td>
                        <td dir="ltr" class="text-nowrap">{{ $r->date->format('Y-m-d') }} {{ $r->time }}</td>
                        <td>{{ $r->party_size }}</td>
                        <td class="small text-muted" style="max-width:240px">{{ $r->notes ?: '—' }}</td>
                        <td>@include('partials.status-badge', ['status' => $r->status, 'map' => \App\Models\TableReservation::STATUSES])</td>
                        <td class="text-end text-nowrap">
                            @if($r->status !== 'confirmed')
                                <form method="POST" action="{{ route('admin.reservations.status', $r) }}" class="d-inline">@csrf<input type="hidden" name="status" value="confirmed"><button class="btn btn-sm btn-wine">{{ t('admin.reservations.confirm') }}</button></form>
                            @endif
                            @if($r->status !== 'cancelled')
                                <form method="POST" action="{{ route('admin.reservations.status', $r) }}" class="d-inline" {{ confirm_attrs('admin.reservations.cancel_confirm') }}>@csrf<input type="hidden" name="status" value="cancelled"><button class="btn btn-sm btn-danger-soft">{{ t('admin.reservations.cancel') }}</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">{{ t('admin.reservations.none') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-4">{{ $reservations->links('pagination::bootstrap-5') }}</div>
</div>
@endsection
