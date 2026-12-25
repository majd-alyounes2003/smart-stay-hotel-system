@php
    $r = config('hotel.restaurant');
    $user = auth()->user();
@endphp
<form method="POST" action="{{ route('reservation.store') }}" class="needs-validation" novalidate>
    @csrf
    <div class="hp-field" aria-hidden="true"><label for="tr-website">Website</label><input type="text" id="tr-website" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="tr-name">{{ t('form.name') }}</label>
            <input type="text" id="tr-name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user?->name) }}" required minlength="2" maxlength="100" autocomplete="name">
            <div class="invalid-feedback">@error('name'){{ $message }}@else{{ t('validation_client.name') }}@enderror</div>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="tr-phone">{{ t('form.phone') }}</label>
            <input type="tel" id="tr-phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user?->phone) }}" required maxlength="30" pattern="[0-9\s\+\(\)\-]{6,30}" autocomplete="tel">
            <div class="invalid-feedback">@error('phone'){{ $message }}@else{{ t('validation_client.phone') }}@enderror</div>
        </div>
        <div class="col-12">
            <label class="form-label" for="tr-email">{{ t('form.email') }}</label>
            <input type="email" id="tr-email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user?->email) }}" required maxlength="150" autocomplete="email">
            <div class="invalid-feedback">@error('email'){{ $message }}@else{{ t('validation_client.email') }}@enderror</div>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="tr-date">{{ t('form.date') }}</label>
            <input type="date" id="tr-date" name="date" class="form-control @error('date') is-invalid @enderror" min="{{ date('Y-m-d') }}" max="{{ now()->addDays($r['max_days_ahead'])->toDateString() }}" value="{{ old('date', date('Y-m-d')) }}" required>
            <div class="invalid-feedback">@error('date'){{ $message }}@else{{ t('validation_client.date') }}@enderror</div>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="tr-time">{{ t('form.time') }}</label>
            <select id="tr-time" name="time" class="form-select @error('time') is-invalid @enderror" required>
                <option value="">—</option>
                @foreach($slots as $slot)
                    <option value="{{ $slot }}" @selected(old('time', '19:00') === $slot)>{{ $slot }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback">@error('time'){{ $message }}@else{{ t('validation_client.required') }}@enderror</div>
        </div>
        <div class="col-sm-4">
            <label class="form-label" for="tr-party">{{ t('form.party_size') }}</label>
            <select id="tr-party" name="party_size" class="form-select @error('party_size') is-invalid @enderror" required>
                @for($p = 1; $p <= $r['max_party']; $p++)
                    <option value="{{ $p }}" @selected((int) old('party_size', 2) === $p)>{{ $p }}</option>
                @endfor
            </select>
            @error('party_size')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="tr-notes">{{ t('form.notes_optional') }}</label>
            <textarea id="tr-notes" name="notes" rows="3" maxlength="500" class="form-control @error('notes') is-invalid @enderror" {{ ta('placeholder', 'booking.table.notes_hint') }}>{{ old('notes') }}</textarea>
            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-wine btn-lg w-100"><i class="bi bi-calendar2-check"></i> {{ t('booking.table.submit') }}</button>
            <p class="small text-muted mt-2 mb-0"><i class="bi bi-clock"></i> {{ t('booking.table.hours', ['opens' => $r['opens'], 'closes' => $r['closes']]) }}</p>
        </div>
    </div>
</form>
