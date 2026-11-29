<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | Reservasi Meja Kafe</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/cafe.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    <header class="site-header">
        <div class="site-wrap header-inner">
            <a class="site-name" href="{{ route('home') }}">Reservasi Meja Kafe</a>

            <nav class="site-nav" aria-label="Navigasi utama">
                @guest
                    <a class="nav-link" href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                    <a class="nav-link" href="{{ route('register') }}" @if (request()->routeIs('register')) aria-current="page" @endif>Daftar</a>
                @else
                    @can('review-accounts')
                        <a class="nav-link" href="{{ route('admin.accounts.index') }}" @if (request()->routeIs('admin.accounts.*')) aria-current="page" @endif>Verifikasi akun</a>
                    @else
                        <a class="nav-link" href="{{ route('account.status') }}" @if (request()->routeIs('account.status')) aria-current="page" @endif>Status akun</a>
                    @endcan

                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn cafe-button cafe-button-outline nav-logout" type="submit">Keluar</button>
                    </form>
                @endguest
            </nav>
        </div>
    </header>

    <main class="site-wrap page-main" id="main-content" tabindex="-1">
        @if (session('status'))
            <div class="alert cafe-notice cafe-notice-success" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert cafe-notice cafe-notice-error" role="alert">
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
