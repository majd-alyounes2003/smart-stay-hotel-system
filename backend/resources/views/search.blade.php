@extends('layouts.app')
@section('title', 'نتائج البحث')
@section('content')
<h4 class="mb-1">الغرف المتاحة</h4>
<p class="text-muted">من {{ $search['check_in'] }} لـ {{ $search['check_out'] }}، {{ $search['guests'] }} أشخاص · <a href="{{ route('home') }}">غيّر البحث</a></p>

@forelse($results as $type)
    <div class="card mb-3">
        <div class="row g-0">
            <div class="col-md-4">
                @if($type->image_url)<img src="{{ $type->image_url }}" class="w-100 h-100" style="object-fit:cover;max-height:220px;border-radius:14px 0 0 14px">@endif
            </div>
            <div class="col-md-8 p-4">
                <h5>{{ $type->name }}</h5>
                <p class="text-muted small">{{ $type->description }}</p>
                <p class="mb-1"><span class="badge bg-success">{{ $type->free_rooms }} غرف فاضية</span></p>
                <p class="mb-3">{{ $type->nights }} ليالي × ${{ $type->price_per_night }} = <b class="fs-5">${{ $type->total_price }}</b></p>
                @auth
                    <form method="POST" action="{{ route('bookings.store') }}">
                        @csrf
                        <input type="hidden" name="room_type_id" value="{{ $type->id }}">
                        <input type="hidden" name="check_in" value="{{ $search['check_in'] }}">
                        <input type="hidden" name="check_out" value="{{ $search['check_out'] }}">
                        <input type="hidden" name="guests" value="{{ $search['guests'] }}">
                        <button class="btn btn-brand">احجز هلّق</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">سجّل دخول لتحجز</a>
                @endauth
            </div>
        </div>
    </div>
@empty
    <div class="alert alert-warning">للأسف ما في غرف فاضية بهالتواريخ. جرّب تواريخ تانية.</div>
@endforelse
@endsection
