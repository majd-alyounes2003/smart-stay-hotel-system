@extends('layouts.app')
@section('title', 'منيو المطعم')
@section('content')
<h4 class="mb-1">منيو المطعم</h4>
@auth
    @if($activeBooking)
        <p class="text-success"><i class="bi bi-house-check"></i> إنت ساكن بالغرفة {{ $activeBooking->room->number }}، فيك تطلب روم سيرفس وتضيف الحساب عالفاتورة.</p>
    @endif
@endauth

<form method="POST" action="{{ route('orders.store') }}">
    @csrf
    @foreach($categories as $cat)
        <h5 class="mt-4">{{ $cat->name }}</h5>
        <div class="row g-3">
            @foreach($cat->items as $item)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if($item->image_url)<img src="{{ $item->image_url }}" style="height:150px;object-fit:cover;border-radius:14px 14px 0 0">@endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between"><b>{{ $item->name }}</b><span class="text-success">${{ $item->price }}</span></div>
                            @if($item->allergens)
                                <div class="small text-danger mt-1"><i class="bi bi-exclamation-triangle"></i> فيه: {{ $item->allergens }}</div>
                            @endif
                            @auth
                                <input type="number" min="0" max="20" name="quantities[{{ $item->id }}]" value="{{ old('quantities.' . $item->id, 0) }}" class="form-control form-control-sm mt-2" style="width:90px">
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endforeach

    @auth
        <div class="card p-4 mt-4 position-sticky bottom-0">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">نوع الطلب</label>
                    <select name="type" class="form-select" id="orderType">
                        <option value="table">طاولة بالمطعم</option>
                        <option value="room_service" @selected($activeBooking)>روم سيرفس</option>
                    </select>
                </div>
                <div class="col-md-2" id="tableBox">
                    <label class="form-label">رقم الطاولة</label>
                    <input name="table_number" class="form-control" value="{{ old('table_number') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">ملاحظات</label>
                    <input name="notes" class="form-control" placeholder="بدون بصل...">
                </div>
                <div class="col-md-4">
                    @if($activeBooking)
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="charge_to_room" value="1" id="ctr" checked><label class="form-check-label" for="ctr">أضف إلى فاتورة الغرفة</label></div>
                    @endif
                    @error('allergy')
                        <div class="form-check text-danger"><input class="form-check-input" type="checkbox" name="confirm_allergy" value="1" id="ca"><label class="form-check-label" for="ca">أنا متأكد، كمّل الطلب</label></div>
                    @enderror
                    <button class="btn btn-brand w-100 mt-2"><i class="bi bi-bag-check"></i> أرسل الطلب للمطبخ</button>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info mt-4"><a href="{{ route('login') }}">سجّل دخول</a> لتقدر تطلب.</div>
    @endauth
</form>
@endsection

@push('scripts')
<script>
    // إخفاء رقم الطاولة إذا الطلب روم سيرفس
    const typeSel = document.getElementById('orderType');
    const toggle = () => document.getElementById('tableBox').style.display = typeSel.value === 'table' ? '' : 'none';
    if (typeSel) { typeSel.addEventListener('change', toggle); toggle(); }
</script>
@endpush
