@extends('layouts.app')
@section('title', 'شاشة المطبخ')
@push('styles')
<style>
    .col-title { font-weight: 700; padding: 8px 12px; border-radius: 10px; color: #fff; }
    .order-card { border-right: 5px solid #ccc; }
    .order-card.late { border-right-color: #dc3545; background: #fff5f5; }
</style>
@endpush
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-fire"></i> شاشة المطبخ (KDS)</h4>
    <span class="small text-muted" id="lastUpdate"></span>
</div>
<div class="row g-3">
    <div class="col-md-4"><div class="col-title bg-secondary mb-2">جديد</div><div id="col-new"></div></div>
    <div class="col-md-4"><div class="col-title bg-warning mb-2">عم يتحضّر</div><div id="col-preparing"></div></div>
    <div class="col-md-4"><div class="col-title bg-success mb-2">جاهز للتسليم</div><div id="col-ready"></div></div>
</div>
@endsection

@push('scripts')
<script>
    // الصفحة بتسأل السيرفر كل 5 ثواني عن الطلبات (Polling)
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const next = { new: ['preparing', 'ابدأ التحضير'], preparing: ['ready', 'جاهز ✔'], ready: ['delivered', 'انسلّم'] };

    async function load() {
        const res = await fetch('{{ route('kitchen.orders') }}', { headers: { 'Accept': 'application/json' } });
        const orders = await res.json();
        ['new', 'preparing', 'ready'].forEach(s => document.getElementById('col-' + s).innerHTML = '');

        orders.forEach(o => {
            const items = o.items.map(i => `<li><b>${i.qty}×</b> ${i.name} ${i.notes ? '<i class="text-danger">(' + i.notes + ')</i>' : ''}</li>`).join('');
            const [nextStatus, label] = next[o.status];
            document.getElementById('col-' + o.status).insertAdjacentHTML('beforeend', `
                <div class="card order-card p-3 mb-2 ${o.minutes > 20 ? 'late' : ''}">
                    <div class="d-flex justify-content-between"><b>#${o.id} · ${o.location}</b><span class="small">${o.minutes} د</span></div>
                    <div class="small text-muted">${o.type_label} · ${o.guest ?? ''}</div>
                    <ul class="mb-2 mt-2">${items}</ul>
                    ${o.notes ? `<div class="small text-danger mb-2">📝 ${o.notes}</div>` : ''}
                    <button class="btn btn-sm btn-dark" onclick="setStatus(${o.id}, '${nextStatus}')">${label}</button>
                </div>`);
        });
        document.getElementById('lastUpdate').textContent = 'آخر تحديث: ' + new Date().toLocaleTimeString('ar');
    }

    async function setStatus(id, status) {
        await fetch(`/kitchen/orders/${id}/status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ status })
        });
        load();
    }

    load();
    setInterval(load, 5000);
</script>
@endpush
