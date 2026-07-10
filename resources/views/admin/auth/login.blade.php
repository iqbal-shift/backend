<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Booking Futsal Bengkalis</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Futsal Bengkalis</h1>
                <p>Silakan masuk ke panel admin</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px; font-size: 13px; padding: 12px 16px;">
                    @foreach ($errors->all() as $error)
                        {{ $error }}
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@futsal.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group form-check" style="margin-bottom: 25px;">
                    <input type="checkbox" id="remember" name="remember" class="form-check-input">
                    <label class="form-label" for="remember" style="margin-bottom: 0; font-weight: 500; cursor: pointer; font-size: 13px; color: var(--text-light);">Ingat Saya</label>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Masuk</button>
            </form>
        </div>
    </div>

</body>
</html>
