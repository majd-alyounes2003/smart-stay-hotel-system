@extends('layouts.app')
@section('title', 'الغرف')
@section('content')
<h4 class="mb-3">حالة الغرف (التنظيف والصيانة)</h4>
@php $colors = ['available' => 'success', 'occupied' => 'primary', 'dirty' => 'warning', 'maintenance' => 'danger']; @endphp
<div class="row g-3">
    @foreach($rooms as $room)
        <div class="col-6 col-md-3">
            <div class="card p-3 border-top border-4 border-{{ $colors[$room->status] }}">
                <div class="d-flex justify-content-between">
                    <b class="fs-5">{{ $room->number }}</b>
                    <span class="badge bg-{{ $colors[$room->status] }}">{{ $room->statusLabel() }}</span>
                </div>
                <div class="small text-muted mb-2">{{ $room->roomType->name }} · الطابق {{ $room->floor }}</div>
                <form method="POST" action="{{ route('admin.rooms.status', $room) }}" class="d-flex gap-1">
                    @csrf
                    <select name="status" class="form-select form-select-sm">
                        @foreach(\App\Models\Room::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($room->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-outline-primary">حفظ</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
