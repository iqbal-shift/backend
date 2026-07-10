<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Booking Futsal Bengkalis</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    @yield('styles')
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            Futsal Bengkalis
        </div>
        <ul class="sidebar-menu">
            <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <span style="margin-right: 10px;">📊</span> Dashboard
                </a>
            </li>
            <li class="{{ Route::is('admin.bookings') || Route::is('admin.bookings.show') ? 'active' : '' }}">
                <a href="{{ route('admin.bookings') }}">
                    <span style="margin-right: 10px;">📅</span> Kelola Booking
                </a>
            </li>
            <li class="{{ Route::is('admin.calendar') ? 'active' : '' }}">
                <a href="{{ route('admin.calendar') }}">
                    <span style="margin-right: 10px;">🗓️</span> Kalender Booking
                </a>
            </li>
            <li class="{{ Route::is('admin.venues') || Route::is('admin.venues.edit') || Route::is('admin.fields.create') || Route::is('admin.fields.edit') ? 'active' : '' }}">
                <a href="{{ route('admin.venues') }}">
                    <span style="margin-right: 10px;">⚽</span> Kelola Lapangan
                </a>
            </li>
            <li class="{{ Route::is('admin.laporan') ? 'active' : '' }}">
                <a href="{{ route('admin.laporan') }}">
                    <span style="margin-right: 10px;">📈</span> Laporan
                </a>
            </li>
        </ul>
        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">Keluar</button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-wrapper">
        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                <span style="margin-right: 8px;">✅</span> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <span style="margin-right: 8px;">❌</span> {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" style="flex-direction: column; align-items: flex-start;">
                <div style="font-weight: 700; margin-bottom: 5px;">Harap perbaiki kesalahan berikut:</div>
                <ul style="list-style-position: inside; margin-left: 10px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
