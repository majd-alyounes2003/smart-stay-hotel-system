@extends('layouts.app')
@section('title', 'meta.admin_rooms.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head"><div>{{ t('admin.rooms.title', [], 'h1') }}{{ t('admin.rooms.text', [], 'p') }}</div></div>
    <div class="row g-3">
        @foreach($rooms as $room)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="room-tile st-{{ $room->status }}">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="num">{{ $room->number }}</span>
                        @include('partials.status-badge', ['status' => $room->status, 'map' => \App\Models\Room::STATUSES])
                    </div>
                    <div class="small text-muted mb-3">{{ tm($room->roomType, 'name') }} · {{ t('common.floor_n', ['floor' => $room->floor]) }}</div>
                    <form method="POST" action="{{ route('admin.rooms.status', $room) }}" class="d-flex gap-1">
                        @csrf
                        <select name="status" class="form-select form-select-sm" {{ ta('aria-label', 'common.status') }}>
                            @foreach(\App\Models\Room::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($room->status === $key) data-i18n="{{ $label }}">{{ __($label) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-sm btn-outline-wine" {{ ta('aria-label', 'common.save') }}><i class="bi bi-check2"></i></button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
