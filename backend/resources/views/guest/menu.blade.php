@extends('layouts.app')
@section('title', 'meta.order.title')
@section('description', 'meta.restaurant.description')
@section('header', 'solid')
@section('inline_errors', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head">
        <div>{{ t('order.title', [], 'h1') }}{{ t('order.text', [], 'p') }}</div>
        <a href="{{ route('restaurant') }}" class="btn btn-quiet btn-sm"><i class="bi bi-book"></i> {{ t('order.full_menu') }}</a>
    </div>

    @auth
        @if($activeBooking)
            <div class="alert-lux alert-success-lux mb-4"><i class="bi bi-house-check"></i>
                <div>{{ t('order.staying', ['room' => $activeBooking->room->number]) }}</div></div>
        @endif
    @else
        <div class="alert-lux alert-info-lux mb-4"><i class="bi bi-info-circle text-wine"></i>
            <div>{{ t('order.login_needed') }} <a href="{{ route('login', ['redirect' => '/menu']) }}" class="fw-semibold">{{ t('nav.login') }}</a></div></div>
    @endauth

    @if($errors->any())
        <div class="alert-lux alert-danger-lux mb-4" role="alert"><i class="bi bi-exclamation-triangle"></i>
            <div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
    @endif

    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
        @csrf
        @foreach($categories as $cat)
            <section class="mb-5">
                <h2 class="h3 mb-3">{{ tm($cat, 'name') }}</h2>
                <div class="row g-3">
                    @foreach($cat->items as $item)
                        @php $qty = (int) old('quantities.' . $item->id, 0); @endphp
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="order-item {{ $qty ? 'has-qty' : '' }}" data-price="{{ $item->price }}">
                                <div class="order-item-media">
                                    @if($item->image_url)
                                        <img src="{{ img_url($item->image_url, 500) }}" {{ tm_attr('alt', $item, 'name') }} loading="lazy" decoding="async">
                                    @else
                                        <i class="bi bi-egg-fried" aria-hidden="true"></i>
                                    @endif
                                </div>
                                <div class="order-item-body">
                                    <div class="d-flex justify-content-between gap-2 mb-1">
                                        {{ tm($item, 'name', 'h3', 'h5 mb-0') }}
                                        <span class="text-wine fw-semibold text-nowrap">{{ money($item->price, 2) }}</span>
                                    </div>
                                    @if($item->description){{ tm($item, 'description', 'p', 'small text-muted mb-2') }}@endif
                                    @if($item->allergens)
                                        <span class="dish-allergens mb-2"><i class="bi bi-exclamation-triangle"></i> {{ t('restaurant.contains') }} {{ tmap(allergen_map($item->allergens)) }}</span>
                                    @endif
                                    @auth
                                        <div class="qty-stepper">
                                            <button type="button" data-step="-1" {{ ta('aria-label', 'order.less') }}><i class="bi bi-dash"></i></button>
                                            <input type="number" min="0" max="20" name="quantities[{{ $item->id }}]" value="{{ $qty }}" inputmode="numeric" {{ ta('aria-label', 'order.quantity') }}>
                                            <button type="button" data-step="1" {{ ta('aria-label', 'order.more') }}><i class="bi bi-plus"></i></button>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        @auth
            <div class="order-bar">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" for="orderType">{{ t('order.type') }}</label>
                        <select name="type" class="form-select" id="orderType">
                            <option value="table" @selected(old('type', $activeBooking ? 'room_service' : 'table') === 'table') data-i18n="{{ 'order_type.table' }}">{{ __('order_type.table') }}</option>
                            <option value="room_service" @selected(old('type', $activeBooking ? 'room_service' : 'table') === 'room_service') @disabled(! $activeBooking) data-i18n="{{ 'order_type.room_service' }}">{{ __('order_type.room_service') }}</option>
                        </select>
                    </div>
                    <div class="col-md-2" id="tableBox">
                        <label class="form-label" for="tableNumber">{{ t('order.table_number') }}</label>
                        <input name="table_number" id="tableNumber" class="form-control" maxlength="10" value="{{ old('table_number') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="orderNotes">{{ t('form.notes_optional') }}</label>
                        <input name="notes" id="orderNotes" class="form-control" maxlength="255" value="{{ old('notes') }}" {{ ta('placeholder', 'order.notes_hint') }}>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <span class="text-muted small">{{ t('order.total') }} (<span id="orderCount">0</span>)</span>
                            <span class="order-total" id="orderTotal">$0.00</span>
                        </div>
                        @if($activeBooking)
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="charge_to_room" value="1" id="ctr" @checked(old('charge_to_room', true))><label class="form-check-label" for="ctr">{{ t('order.charge_to_room') }}</label></div>
                        @endif
                        @error('allergy')
                            <div class="form-check text-danger"><input class="form-check-input" type="checkbox" name="confirm_allergy" value="1" id="ca"><label class="form-check-label" for="ca">{{ t('order.confirm_allergy') }}</label></div>
                        @enderror
                        <button type="submit" class="btn btn-wine w-100 mt-2" id="orderSubmit"><i class="bi bi-bag-check"></i> {{ t('order.send') }}</button>
                    </div>
                </div>
            </div>
        @endauth
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('orderForm');
    const typeSel = document.getElementById('orderType');
    if (!form || !typeSel) return;
    const tableBox = document.getElementById('tableBox');
    const tableInput = document.getElementById('tableNumber');
    const totalEl = document.getElementById('orderTotal');
    const countEl = document.getElementById('orderCount');
    const submit = document.getElementById('orderSubmit');

    // Table number only matters for orders served at a table.
    const toggleTable = () => {
        const isTable = typeSel.value === 'table';
        tableBox.style.display = isTable ? '' : 'none';
        tableInput.required = isTable;
    };
    typeSel.addEventListener('change', toggleTable);
    toggleTable();

    const recalc = () => {
        let total = 0, count = 0;
        form.querySelectorAll('.order-item').forEach((card) => {
            const input = card.querySelector('input[type="number"]');
            const q = Math.max(0, Math.min(20, parseInt(input.value, 10) || 0));
            input.value = q;
            card.classList.toggle('has-qty', q > 0);
            total += q * parseFloat(card.dataset.price);
            count += q;
        });
        totalEl.textContent = '$' + total.toFixed(2);
        countEl.textContent = count;
        submit.disabled = count === 0;
    };
    form.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-step]');
        if (!btn) return;
        const input = btn.parentElement.querySelector('input');
        input.value = (parseInt(input.value, 10) || 0) + parseInt(btn.dataset.step, 10);
        recalc();
    });
    form.addEventListener('input', recalc);
    recalc();
});
</script>
@endpush
