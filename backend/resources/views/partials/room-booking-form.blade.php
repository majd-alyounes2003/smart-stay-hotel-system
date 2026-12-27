{{--
    Room booking form, shared by the booking page and each room's page.
    Signed-in guests book directly; visitors first see live availability,
    then sign in and come straight back to confirm.
--}}
@php
    $compact = $compact ?? false;
    $selectedType = $roomTypes->firstWhere('id', old('room_type_id', $selected ?: null)) ?? $roomTypes->first();
    $maxGuests = $compact ? $selectedType->capacity : $roomTypes->max('capacity');
@endphp
<form method="{{ auth()->check() ? 'POST' : 'GET' }}" action="{{ auth()->check() ? route('bookings.store') : route('search') }}" class="needs-validation" novalidate>
    @auth @csrf @endauth
    <div class="row g-3">
        @if($compact)
            <input type="hidden" name="room_type_id" value="{{ $selectedType->id }}">
        @else
            <div class="col-12">
                <label class="form-label" for="rb-room">{{ t('form.room') }}</label>
                <select id="rb-room" name="room_type_id" class="form-select @error('room_type_id') is-invalid @enderror" data-room-select required>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" data-capacity="{{ $type->capacity }}" @selected($selectedType && $type->id === $selectedType->id)
                                data-tr="{{ json_encode($type->trMap('name'), JSON_UNESCAPED_UNICODE) }}">{{ $type->tr('name') }}</option>
                    @endforeach
                </select>
                @error('room_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endif
        <div class="col-sm-6">
            <label class="form-label" for="rb-in">{{ t('form.check_in') }}</label>
            <input type="date" id="rb-in" name="check_in" class="form-control @error('check_in') is-invalid @enderror" data-checkin
                   min="{{ date('Y-m-d') }}" max="{{ now()->addYear()->toDateString() }}" value="{{ old('check_in', date('Y-m-d')) }}" required>
            <div class="invalid-feedback">@error('check_in'){{ $message }}@else{{ t('validation_client.date') }}@enderror</div>
        </div>
        <div class="col-sm-6">
            <label class="form-label" for="rb-out">{{ t('form.check_out') }}</label>
            <input type="date" id="rb-out" name="check_out" class="form-control @error('check_out') is-invalid @enderror" data-checkout
                   max="{{ now()->addYear()->toDateString() }}" value="{{ old('check_out', date('Y-m-d', strtotime('+2 days'))) }}" required>
            <div class="invalid-feedback">@error('check_out'){{ $message }}@else{{ t('validation_client.check_out') }}@enderror</div>
        </div>
        <div class="col-12">
            <label class="form-label" for="rb-guests">{{ t('form.guests') }}</label>
            <input type="number" id="rb-guests" name="guests" class="form-control @error('guests') is-invalid @enderror" data-guests
                   min="1" max="{{ $maxGuests }}" value="{{ old('guests', min(2, $maxGuests)) }}" required>
            @php $cap = $compact ? $maxGuests : ($selectedType?->capacity ?? $maxGuests); @endphp
            <div class="form-text" data-capacity-hint data-i18n="form.max_guests" data-i18n-params='{"count":{{ (int) $cap }}}'>{{ __('form.max_guests', ['count' => $cap]) }}</div>
            <div class="invalid-feedback">@error('guests'){{ $message }}@else{{ t('validation_client.guests') }}@enderror</div>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-wine btn-lg w-100">
                @auth<i class="bi bi-check2-circle"></i> {{ t('booking.room.confirm') }}@else<i class="bi bi-search"></i> {{ t('booking.room.check') }}@endauth
            </button>
            @guest
                <p class="small text-muted mt-2 mb-0"><i class="bi bi-info-circle"></i> {{ t('booking.room.guest_note') }}</p>
            @endguest
        </div>
    </div>
</form>
