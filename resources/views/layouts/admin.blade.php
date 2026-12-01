<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | The Café Terrace</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[#e5c4c3] bg-linear-to-br from-[#edd3d0] via-[#e5c4c3] to-[#dbb6b8] text-[#351e15] antialiased">
    @php
        $navigation = [
            [
                'route' => 'admin.accounts.index',
                'pattern' => 'admin.accounts.*',
                'label' => 'Verifikasi Akun',
                'icon' => 'M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2H4Z',
            ],
            [
                'route' => 'admin.reservations.index',
                'pattern' => 'admin.reservations.*',
                'label' => 'Verifikasi Reservasi',
                'icon' => 'M7 3v4m10-4v4M3 10h18M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z',
            ],
            [
                'route' => 'admin.payments.index',
                'pattern' => 'admin.payments.*',
                'label' => 'Verifikasi Pembayaran',
                'icon' => 'M3 9h18M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z',
            ],
            [
                'route' => 'admin.announcements.index',
                'pattern' => 'admin.announcements.*',
                'label' => 'Kelola Pengumuman',
                'icon' => 'm4 9 16-5v16L4 15a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2Zm2 7 2 5h3l-2-4m13-7v4',
            ],
        ];
    @endphp

    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    <header class="border-b border-[#b89b8e] bg-[#f8f0e6] shadow-sm">
        <div class="mx-auto flex min-h-18 max-w-[110rem] items-center justify-between gap-3 px-4 py-3 sm:px-8 lg:min-h-24 lg:px-10">
            <a class="font-cafe-heading text-[clamp(1.4rem,4vw,3.25rem)] leading-tight font-bold text-[#351e15] italic no-underline"
                href="{{ route('home') }}">The Café Terrace</a>

            <form method="post" action="{{ route('logout') }}">
                @csrf
                <button class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-xl border border-[#a48271] px-3 py-2 text-sm font-semibold whitespace-nowrap text-[#351e15] hover:bg-[#eee0d3] sm:px-5 sm:text-base"
                    type="submit">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m0-8h11m-4-4 4 4-4 4" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <div class="mx-auto grid w-full max-w-[110rem] min-w-0 gap-4 px-3 py-5 sm:gap-5 sm:px-6 sm:py-8 lg:grid-cols-[14rem_minmax(0,1fr)] lg:items-start lg:py-14 xl:grid-cols-[16.5rem_minmax(0,1fr)] xl:px-8 xl:py-[4.5rem] 2xl:grid-cols-[18.25rem_minmax(0,1fr)]">
        <aside class="min-w-0 rounded-[1.5rem] border border-[#b89b8e] bg-[#f9f1e8] p-2 shadow-[0_12px_28px_-15px_#58372680] lg:mt-14 lg:rounded-[2rem] lg:py-5 xl:mt-[4.75rem]">
            <nav class="grid grid-cols-2 gap-1.5 lg:grid-cols-1 lg:gap-2" aria-label="Navigasi admin">
                @foreach ($navigation as $item)
                    @php($active = request()->routeIs($item['pattern']))

                    <a href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        @class([
                            'flex min-h-11 items-center gap-2 rounded-xl px-2.5 py-2 text-[0.8125rem] leading-tight font-semibold no-underline sm:px-3 sm:text-sm lg:min-h-14 lg:gap-3 xl:px-4 xl:text-[0.95rem] 2xl:text-base',
                            'bg-[#78503e] text-white' => $active,
                            'text-[#452b20] hover:bg-[#eddfd3]' => ! $active,
                        ])>
                        <svg class="size-5 shrink-0 xl:size-6" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="{{ $item['icon'] }}" />
                        </svg>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <main class="min-w-0 rounded-[1.5rem] border border-[#b89b8e] bg-[#fbf3ea] px-4 py-5 shadow-[0_16px_35px_-18px_#58372680] sm:p-6 lg:min-h-[30rem] lg:rounded-[2rem] xl:p-9 2xl:min-h-[39rem]"
            id="main-content" tabindex="-1" aria-labelledby="admin-page-title">
            <h1 class="text-[clamp(1.8rem,4vw,3.3rem)] leading-[1.08] font-bold tracking-[-0.04em]"
                id="admin-page-title">@yield('title', 'Admin')</h1>
            @hasSection('description')
                <p class="mt-2 text-base leading-snug text-[#634638] sm:text-lg xl:text-xl">
                    @yield('description')
                </p>
            @endif

            @if (session('status') || $errors->any())
                <div class="mt-5">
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
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
