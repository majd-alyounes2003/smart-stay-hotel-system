@extends('layouts.app')
@section('title', 'meta.admin_menu.title')
@section('header', 'solid')
@section('noindex', '1')

@section('content')
<div class="container-xxl py-5">
    <div class="page-head"><div>{{ t('admin.menu.title', [], 'h1') }}{{ t('admin.menu.text', [], 'p') }}</div></div>

    <div class="card-lux card-lux-body mb-5">
        {{ t('admin.menu.add', [], 'h2', 'h5 mb-3') }}
        <form method="POST" action="{{ route('admin.menu.store') }}" class="row g-3 needs-validation" novalidate>
            @csrf
            <div class="col-md-4">
                <label class="form-label" for="m-cat">{{ t('admin.menu.category') }}</label>
                <select name="menu_category_id" id="m-cat" class="form-select" required>
                    @foreach($categories as $cat)<option value="{{ $cat->id }}" data-tr="{{ json_encode($cat->trMap('name'), JSON_UNESCAPED_UNICODE) }}">{{ $cat->tr('name') }}</option>@endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-price">{{ t('admin.menu.price') }}</label>
                <input name="price" id="m-price" type="number" step="0.01" min="0" class="form-control" value="{{ old('price') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-img">{{ t('admin.menu.image') }}</label>
                <input name="image_url" id="m-img" type="url" class="form-control" value="{{ old('image_url') }}" placeholder="https://">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-name">{{ t('admin.menu.name_ar') }}</label>
                <input name="name" id="m-name" class="form-control" value="{{ old('name') }}" required maxlength="100" dir="rtl" lang="ar">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-name-en">{{ t('admin.menu.name_en') }}</label>
                <input name="name_en" id="m-name-en" class="form-control" value="{{ old('name_en') }}" maxlength="100" dir="ltr" lang="en">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-name-fa">{{ t('admin.menu.name_fa') }}</label>
                <input name="name_fa" id="m-name-fa" class="form-control" value="{{ old('name_fa') }}" maxlength="100" dir="rtl" lang="fa">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-desc">{{ t('admin.menu.desc_ar') }}</label>
                <input name="description" id="m-desc" class="form-control" value="{{ old('description') }}" maxlength="500" dir="rtl" lang="ar">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-desc-en">{{ t('admin.menu.desc_en') }}</label>
                <input name="description_en" id="m-desc-en" class="form-control" value="{{ old('description_en') }}" maxlength="500" dir="ltr" lang="en">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="m-desc-fa">{{ t('admin.menu.desc_fa') }}</label>
                <input name="description_fa" id="m-desc-fa" class="form-control" value="{{ old('description_fa') }}" maxlength="500" dir="rtl" lang="fa">
            </div>
            <div class="col-md-8">
                <label class="form-label" for="m-all">{{ t('admin.menu.allergens') }}</label>
                <input name="allergens" id="m-all" class="form-control" value="{{ old('allergens') }}" maxlength="255" {{ ta('placeholder', 'form.allergies_hint') }}>
            </div>
            <div class="col-md-4 d-flex flex-column justify-content-end">
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_featured" value="1" id="m-feat"><label class="form-check-label" for="m-feat">{{ t('admin.menu.featured') }}</label></div>
                <button class="btn btn-wine w-100"><i class="bi bi-plus-lg"></i> {{ t('admin.menu.add_btn') }}</button>
            </div>
        </form>
    </div>

    @foreach($categories as $cat)
        <h2 class="h4 mt-4 mb-3">{{ tm($cat, 'name') }}</h2>
        <div class="card-lux mb-3">
            <div class="table-responsive">
                <table class="table table-lux">
                    <tbody>
                    @foreach($cat->items as $item)
                        <tr class="{{ $item->is_available ? '' : 'opacity-50' }}">
                            <td>{{ tm($item, 'name', 'strong') }} @if($item->is_featured)<i class="bi bi-star-fill text-wine small" title="★"></i>@endif</td>
                            <td class="text-nowrap">{{ money($item->price, 2) }}</td>
                            <td class="small text-muted">@if($item->allergens){{ tmap(allergen_map($item->allergens)) }}@endif</td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.menu.feature', $item) }}" class="d-inline">@csrf
                                    <button class="btn btn-sm btn-quiet" {{ ta('title', $item->is_featured ? 'admin.menu.unfeature' : 'admin.menu.feature') }}><i class="bi {{ $item->is_featured ? 'bi-star-fill' : 'bi-star' }}"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.menu.toggle', $item) }}" class="d-inline">@csrf
                                    <button class="btn btn-sm {{ $item->is_available ? 'btn-danger-soft' : 'btn-outline-wine' }}">{{ t($item->is_available ? 'admin.menu.hide' : 'admin.menu.show') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
@endsection
