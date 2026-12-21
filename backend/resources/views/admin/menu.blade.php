@extends('layouts.app')
@section('title', 'إدارة المنيو')
@section('content')
<h4 class="mb-3">إدارة المنيو</h4>
<div class="card p-4 mb-4">
    <h6>إضافة طبق جديد</h6>
    <form method="POST" action="{{ route('admin.menu.store') }}" class="row g-2">
        @csrf
        <div class="col-md-2">
            <select name="menu_category_id" class="form-select" required>
                @foreach($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-2"><input name="name" class="form-control" placeholder="اسم الطبق" required></div>
        <div class="col-md-1"><input name="price" type="number" step="0.01" class="form-control" placeholder="السعر" required></div>
        <div class="col-md-2"><input name="allergens" class="form-control" placeholder="الحساسيات: حليب,مكسرات"></div>
        <div class="col-md-2"><input name="image_url" class="form-control" placeholder="رابط صورة"></div>
        <div class="col-md-2"><input name="description" class="form-control" placeholder="وصف"></div>
        <div class="col-md-1"><button class="btn btn-brand w-100">إضافة</button></div>
    </form>
</div>

@foreach($categories as $cat)
    <h6 class="mt-3">{{ $cat->name }}</h6>
    <div class="card p-2">
        <table class="table table-sm align-middle mb-0">
            @foreach($cat->items as $item)
                <tr class="{{ $item->is_available ? '' : 'table-secondary' }}">
                    <td>{{ $item->name }}</td>
                    <td>${{ $item->price }}</td>
                    <td class="small text-danger">{{ $item->allergens }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.menu.toggle', $item) }}">@csrf
                            <button class="btn btn-sm {{ $item->is_available ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                {{ $item->is_available ? 'إخفاء (خلص)' : 'إظهار' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endforeach
@endsection
