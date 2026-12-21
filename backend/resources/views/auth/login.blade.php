@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4">
            <h4 class="mb-3 text-center">تسجيل الدخول</h4>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">الإيميل</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة السر</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">تذكّرني</label>
                </div>
                <button class="btn btn-brand w-100">دخول</button>
            </form>
            <p class="text-center mt-3 mb-0 small">ما عندك حساب؟ <a href="{{ route('register') }}">سجّل هلّق</a></p>
        </div>
        <div class="card p-3 mt-3 small text-muted">
            <b>حسابات تجريبية</b> (كلمة السر: password)<br>
            admin@smartstay.test · reception@smartstay.test · chef@smartstay.test · guest@smartstay.test
        </div>
    </div>
</div>
@endsection
