
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RS Sehat UTS</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

</head>

<body>
    <div class="container">
        {{-- Kiri - Konten Utama --}}
        <div class="left-section">
            <img src="https://i.pinimg.com/736x/51/8b/c5/518bc55afabcc1def73a5d5c52f01989.jpg" alt="RS Logo" class="logo">

            <h1>Selamat Datang di RS Sehat</h1>
            <p>Sistem Antrian Digital — Mudah, Cepat, dan Terintegrasi. Layanan rumah sakit kini lebih efisien dan transparan untuk pasien dan petugas.</p>

            @if (Route::has('login'))
                <div class="buttons">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-dashboard">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>

        {{-- Kanan - Gambar Ilustrasi --}}
        <div class="right-section">
            <div class="overlay"></div>
        </div>
    </div>
</body>
</html>
