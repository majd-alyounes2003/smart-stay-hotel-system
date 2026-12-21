@extends('layouts.app')
@section('title', 'حجوزاتي')
@section('content')
<h4 class="mb-3">حجوزاتي</h4>
@forelse($bookings as $b)
    <div class="card p-3 mb-2">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <b>{{ $b->room->roomType->name }}</b>، غرفة {{ $b->room->number }}
                <div class="small text-muted">{{ $b->check_in->format('Y-m-d') }} ← {{ $b->check_out->format('Y-m-d') }} · رمز: {{ $b->code }}</div>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <span class="badge bg-secondary">{{ $b->status_label }}</span>
                <a href="{{ route('bookings.show', $b) }}" class="btn btn-sm btn-outline-primary">التفاصيل والفاتورة</a>
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-info">ما عندك حجوزات لسا. <a href="{{ route('home') }}">احجز غرفة</a></div>
@endforelse
@endsection
