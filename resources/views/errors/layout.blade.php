<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Reservasi Meja Kafe</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.25rem;
            background: #f6efe6;
            color: #31251e;
            font: 1rem/1.6 system-ui, sans-serif;
        }

        main {
            width: min(100%, 38rem);
            padding: clamp(1.5rem, 6vw, 3rem);
            border: 1px solid #e5d7ca;
            border-radius: 1rem;
            background: #fffdf8;
        }

        .code { margin: 0 0 .5rem; color: #893b2c; font-weight: 700; }
        h1 { margin: 0; font: 600 clamp(2rem, 6vw, 3.1rem)/1.15 Georgia, serif; }
        p { margin: .75rem 0 1.5rem; color: #67564a; }
        a { color: #893b2c; font-weight: 600; text-underline-offset: .2em; }
        a:focus-visible { outline: 3px solid #a84a34; outline-offset: 3px; }
    </style>
</head>
<body>
    <main role="alert" aria-labelledby="error-title">
        <p class="code">Error @yield('status')</p>
        <h1 id="error-title">@yield('title')</h1>
        <p>@yield('message')</p>
        <a href="{{ url('/') }}">Kembali ke beranda</a>
    </main>
</body>
</html>
