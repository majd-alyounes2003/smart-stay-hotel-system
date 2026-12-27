@php
    $tones = [
        'confirmed' => 'info', 'checked_in' => 'success', 'checked_out' => 'secondary', 'cancelled' => 'danger',
        'new' => 'secondary', 'preparing' => 'warning', 'ready' => 'info', 'delivered' => 'success',
        'available' => 'success', 'occupied' => 'primary', 'dirty' => 'warning', 'maintenance' => 'danger',
        'pending' => 'warning',
    ];
@endphp
<span class="badge-soft badge-{{ $tones[$status] ?? 'secondary' }}">{{ t($map[$status] ?? $status) }}</span>
