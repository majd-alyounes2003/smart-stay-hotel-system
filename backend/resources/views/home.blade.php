@extends('layouts.app')
@section('title', 'الرئيسية')

@section('hero')
<section class="hero">
    <div class="container">
        <h1 class="fw-bold mb-2">أهلاً فيك بـ Smart Stay</h1>
        <p class="lead mb-4">احجز غرفتك، واطلب أكلك من مطعم الفندق، وادفع كل شي بفاتورة وحدة.</p>
        {{-- فورم البحث عن غرف فاضية --}}
        <form action="{{ route('search') }}" class="card p-3 text-dark">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">تاريخ الوصول</label>
                    <input type="date" name="check_in" class="form-control" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">تاريخ المغادرة</label>
                    <input type="date" name="check_out" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">عدد الأشخاص</label>
                    <input type="number" name="guests" class="form-control" min="1" max="10" value="2" required>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-brand w-100"><i class="bi bi-search"></i> دوّر على غرفة</button>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection

@section('content')
<h3 class="mb-3">غرفنا</h3>
<div class="row g-4">
    @foreach($roomTypes as $type)
        <div class="col-md-4">
            <div class="card h-100">
                @if($type->image_url)<img src="{{ $type->image_url }}" class="room-img" alt="{{ $type->name }}">@endif
                <div class="card-body">
                    <h5>{{ $type->name }}</h5>
                    <p class="text-muted small">{{ $type->description }}</p>
                    <div class="d-flex justify-content-between">
                        <span><i class="bi bi-people"></i> حتى {{ $type->capacity }} أشخاص</span>
                        <b class="text-success">${{ $type->price_per_night }} / ليلة</b>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mt-2">
    <div class="col-md-4"><div class="card p-4 text-center"><i class="bi bi-qr-code fs-1 text-primary"></i><h6 class="mt-2">مفتاح رقمي</h6><p class="small text-muted mb-0">افتح غرفتك بـ QR من التطبيق</p></div></div>
    <div class="col-md-4"><div class="card p-4 text-center"><i class="bi bi-cup-hot fs-1 text-warning"></i><h6 class="mt-2">روم سيرفس</h6><p class="small text-muted mb-0">اطلب أكلك ليوصل عالغرفة</p></div></div>
    <div class="col-md-4"><div class="card p-4 text-center"><i class="bi bi-receipt fs-1 text-success"></i><h6 class="mt-2">فاتورة وحدة</h6><p class="small text-muted mb-0">كل المصاريف بتندفع مرة وحدة عند المغادرة</p></div></div>
</div>
@endsection
