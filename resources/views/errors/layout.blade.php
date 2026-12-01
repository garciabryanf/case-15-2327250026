<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | The Café Terrace</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 1.25rem;
            background: #e5c4c3;
            color: #351e15;
            font: 1rem/1.6 system-ui, sans-serif;
        }

        main {
            width: min(100%, 38rem);
            padding: clamp(1.5rem, 6vw, 3rem);
            border: 1px solid #b89b8e;
            border-radius: 1.5rem;
            background: #fbf3ea;
            box-shadow: 0 16px 35px -18px #58372680;
        }

        .code { margin: 0 0 .5rem; color: #78503e; font-weight: 700; }
        h1 { margin: 0; font: 600 clamp(2rem, 6vw, 3.1rem)/1.15 Georgia, serif; }
        p { margin: .75rem 0 1.5rem; color: #634638; }
        a { color: #6c4534; font-weight: 600; text-underline-offset: .2em; }
        a:focus-visible { outline: 3px solid #78503e; outline-offset: 3px; }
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
