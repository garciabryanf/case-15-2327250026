<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Reservasi Meja Kafe</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen antialiased">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    <header class="site-header">
        <div class="site-wrap header-inner">
            <a class="site-name" href="{{ route('home') }}">Reservasi Meja Kafe</a>

            <nav class="site-nav" aria-label="Navigasi utama">
                @guest
                    <a class="cafe-nav-link" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                    <a class="cafe-nav-link" href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
                @else
                    @can('access-admin')
                        <a class="cafe-nav-link" href="{{ route('admin.accounts.index') }}" @if (request()->routeIs('admin.accounts.*')) aria-current="page" @endif>Verifikasi akun</a>
                        <a class="cafe-nav-link" href="{{ route('admin.reservations.index') }}" @if (request()->routeIs('admin.reservations.*')) aria-current="page" @endif>Verifikasi reservasi</a>
                        <a class="cafe-nav-link" href="{{ route('admin.payments.index') }}" @if (request()->routeIs('admin.payments.*')) aria-current="page" @endif>Verifikasi pembayaran</a>
                        <a class="cafe-nav-link" href="{{ route('admin.announcements.index') }}" @if (request()->routeIs('admin.announcements.*')) aria-current="page" @endif>Kelola pengumuman</a>
                    @else
                        <a class="cafe-nav-link" href="{{ route('account.status') }}" @if (request()->routeIs('account.status')) aria-current="page" @endif>Status akun</a>
                        @can('make-reservations')
                            <a class="cafe-nav-link" href="{{ route('reservations.index') }}" @if (request()->routeIs('reservations.*')) aria-current="page" @endif>Reservasi saya</a>
                        @endcan
                        <a class="cafe-nav-link" href="{{ route('announcements.index') }}" @if (request()->routeIs('announcements.index')) aria-current="page" @endif>Pengumuman</a>
                    @endcan

                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="cafe-button cafe-button-outline nav-logout" type="submit">Keluar</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main class="site-wrap page-main" id="main-content" tabindex="-1">
        @if (session('status'))
            <div class="cafe-notice cafe-notice-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="cafe-notice cafe-notice-error" role="alert">
                <p>Periksa kembali dengan memperhatikan pesan berikut.</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
