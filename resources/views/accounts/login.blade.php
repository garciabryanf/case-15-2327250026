@extends('layouts.cafe')

@section('title', 'Masuk')

@section('content')
    <section class="account-card" aria-labelledby="login-title">
        <a class="cafe-button cafe-button-outline mb-5" href="{{ route('home') }}">Kembali ke beranda</a>

        <h1 id="login-title">Masuk</h1>
        <p class="page-description">Masuk untuk membuka akunmu.</p>

        <form class="account-form" method="post" action="{{ route('login.store') }}">
            @csrf

            <div>
                <label class="cafe-form-label" for="email">Email</label>
                <input class="cafe-form-control" id="email" name="email" type="email" value="{{ old('email') }}"
                    autocomplete="username" required @error('email') aria-invalid="true" @enderror>
            </div>

            <div>
                <label class="cafe-form-label" for="password">Kata sandi</label>
                <input class="cafe-form-control" id="password" name="password" type="password"
                    autocomplete="current-password" required @error('password') aria-invalid="true" @enderror>
            </div>

            <button class="cafe-button cafe-button-primary" type="submit">Masuk</button>
        </form>

        <p class="account-footnote">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    </section>
@endsection
