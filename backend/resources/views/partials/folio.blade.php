{{-- Unified bill (folio): stay + restaurant + services --}}
@php $sources = ['room' => ['bi-door-open', 'folio.source.room'], 'restaurant' => ['bi-cup-hot', 'folio.source.restaurant'], 'service' => ['bi-bell', 'folio.source.service']]; @endphp
<div class="table-responsive">
    <table class="table table-lux">
        <thead><tr><th>{{ t('folio.item') }}</th><th>{{ t('folio.type') }}</th><th>{{ t('folio.date') }}</th><th class="text-end">{{ t('folio.amount') }}</th></tr></thead>
        <tbody>
        @foreach($booking->folioItems as $item)
            <tr>
                <td>
                    @if(! empty($item->meta['key']))
                        {{ t($item->meta['key'], $item->meta['params'] ?? []) }}
                    @else
                        {{ $item->description }}
                    @endif
                </td>
                <td><span class="badge-soft badge-secondary"><i class="bi {{ $sources[$item->source][0] ?? 'bi-dot' }}"></i>{{ t($sources[$item->source][1] ?? 'folio.source.service') }}</span></td>
                <td class="small text-muted" dir="ltr">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                <td class="text-end text-nowrap">{{ money($item->amount, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot><tr><td colspan="3">{{ t('folio.total') }}</td><td class="text-end text-nowrap fs-5">{{ money($booking->folio_total, 2) }}</td></tr></tfoot>
    </table>
</div>
