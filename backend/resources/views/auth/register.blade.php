@extends('layouts.app')
@section('title', 'حساب جديد')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h4 class="mb-3 text-center">إنشاء حساب جديد</h4>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">الاسم الكامل</label>
                        <input name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">رقم الموبايل</label>
                        <input name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">الإيميل</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">كلمة السر (8 أحرف عالأقل)</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">تأكيد كلمة السر</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">الحساسيات الغذائية (اختياري)</label>
                    <input name="allergies" value="{{ old('allergies') }}" class="form-control" placeholder="مثلاً: مكسرات,حليب">
                    <div class="form-text">النظام رح ينبّهك إذا طلبت طبق فيه هالمواد.</div>
                </div>
                <button class="btn btn-brand w-100">إنشاء الحساب</button>
            </form>
        </div>
    </div>
</div>
@endsection
