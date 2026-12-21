<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Smart Stay') | فندق ومطعم</title>
    {{-- Bootstrap بنسخة RTL للعربي + خط Cairo --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --brand: #0f4c5c; --accent: #e36414; }
        body { font-family: 'Cairo', sans-serif; background: #f6f7f9; }
        .navbar { background: var(--brand); }
        .btn-brand { background: var(--accent); color: #fff; border: none; }
        .btn-brand:hover { background: #c4520c; color: #fff; }
        .card { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.05); }
        .stat-card .value { font-size: 1.8rem; font-weight: 700; color: var(--brand); }
        .hero { background: linear-gradient(135deg, rgba(15,76,92,.92), rgba(15,76,92,.7)),
                url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600') center/cover;
                color: #fff; padding: 80px 0; }
        .room-img { height: 200px; object-fit: cover; border-radius: 14px 14px 0 0; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-building"></i> Smart Stay</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">المطعم</a></li>
                @auth
                    @if(auth()->user()->role === 'guest')
                        <li class="nav-item"><a class="nav-link" href="{{ route('bookings.index') }}">حجوزاتي</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">طلباتي</a></li>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.bookings') }}">الحجوزات</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.rooms') }}">الغرف</a></li>
                    @endif
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.menu') }}">المنيو</a></li>
                    @endif
                    @if(in_array(auth()->user()->role, ['admin', 'chef']))
                        <li class="nav-item"><a class="nav-link" href="{{ route('kitchen.index') }}">المطبخ</a></li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-white-50 small"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-sm btn-outline-light">خروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">تسجيل دخول</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-brand">حساب جديد</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('hero')

<main class="container py-4">
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center text-muted small py-4">Smart Stay © {{ date('Y') }}، نظام إدارة الفندق والمطعم</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
