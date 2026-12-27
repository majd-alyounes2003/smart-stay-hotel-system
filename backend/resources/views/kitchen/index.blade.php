@extends('layouts.app')
@section('title', 'meta.kitchen.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head">
        <div>{{ t('kitchen.title', [], 'h1') }}{{ t('kitchen.text', [], 'p') }}</div>
        <span class="small text-muted" id="lastUpdate" aria-live="polite"></span>
    </div>
    <div class="row g-4">
        @foreach(['new' => 'kitchen.col.new', 'preparing' => 'kitchen.col.preparing', 'ready' => 'kitchen.col.ready'] as $status => $label)
            <div class="col-md-4">
                <div class="kds-col-title kds-{{ $status }}"><span>{{ t($label) }}</span><span class="badge bg-white text-dark" id="count-{{ $status }}">0</span></div>
                <div id="col-{{ $status }}"></div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Polls the server every 5 seconds; labels follow the selected interface language.
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const next = { new: ['preparing', 'kitchen.action.start'], preparing: ['ready', 'kitchen.action.ready'], ready: ['delivered', 'kitchen.action.delivered'] };
    const T = (k, p) => window.SS ? SS.t(k, p) : k;
    let orders = [];
    let lastUpdate = null;

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const name = (n) => (n && typeof n === 'object') ? (n[SS.locale] ?? Object.values(n)[0]) : n;

    function render() {
        ['new', 'preparing', 'ready'].forEach((s) => {
            document.getElementById('col-' + s).innerHTML = '';
            document.getElementById('count-' + s).textContent = orders.filter((o) => o.status === s).length;
        });
        orders.forEach((o) => {
            const items = o.items.map((i) => `<li><b>${i.qty}×</b> ${esc(name(i.name))}${i.notes ? ` <i class="text-danger">(${esc(i.notes)})</i>` : ''}</li>`).join('');
            const [nextStatus, label] = next[o.status];
            const where = o.type === 'table' ? T('common.table_n', { number: o.table ?? '-' }) : T('common.room_n', { number: o.room ?? '-' });
            const type = T(o.type === 'table' ? 'order_type.table' : 'order_type.room_service');
            document.getElementById('col-' + o.status).insertAdjacentHTML('beforeend', `
                <div class="kds-card ${o.minutes > 20 ? 'is-late' : ''}">
                    <div class="d-flex justify-content-between"><b>#${o.id} · ${esc(where)}</b><span class="small">${esc(T('kitchen.minutes', { count: o.minutes }))}</span></div>
                    <div class="small text-muted">${esc(type)} · ${esc(o.guest)}</div>
                    <ul>${items}</ul>
                    ${o.notes ? `<div class="small text-danger mb-2"><i class="bi bi-sticky"></i> ${esc(o.notes)}</div>` : ''}
                    <button type="button" class="btn btn-sm btn-wine" data-id="${o.id}" data-status="${nextStatus}">${esc(T(label))}</button>
                </div>`);
        });
        if (lastUpdate) document.getElementById('lastUpdate').textContent = T('kitchen.updated', { time: lastUpdate.toLocaleTimeString(SS.locale === 'fa' ? 'fa-IR' : SS.locale) });
    }

    async function load() {
        try {
            const res = await fetch(@json(route('kitchen.orders')), { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            orders = await res.json();
            lastUpdate = new Date();
            render();
        } catch (e) { /* network hiccup: try again on the next tick */ }
    }

    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-status]');
        if (!btn) return;
        btn.disabled = true;
        await fetch(`{{ url('/kitchen/orders') }}/${btn.dataset.id}/status`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ status: btn.dataset.status })
        });
        load();
    });

    document.addEventListener('ss:ready', render);
    document.addEventListener('ss:locale', render);
    load();
    setInterval(load, 5000);
});
</script>
@endpush
