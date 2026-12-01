@extends('layouts.cafe')

@section('title', 'Daftar akun')

@section('content')
    <section class="account-card" aria-labelledby="register-title">
        <a class="cafe-button cafe-button-outline mb-5" href="{{ route('home') }}">Kembali ke beranda</a>

        <h1 id="register-title">Daftar akun</h1>
        <p class="page-description">Akunmu akan diperiksa oleh admin setelah pendaftaran.</p>

        <form class="account-form" method="post" action="{{ route('register.store') }}">
            @csrf

            <div>
                <label class="cafe-form-label" for="name">Nama lengkap</label>
                <input class="cafe-form-control" id="name" name="name" type="text" value="{{ old('name') }}"
                    autocomplete="name" required @error('name') aria-invalid="true" @enderror>
            </div>

            <div>
                <label class="cafe-form-label" for="email">Email</label>
                <input class="cafe-form-control" id="email" name="email" type="email" value="{{ old('email') }}"
                    autocomplete="email" required @error('email') aria-invalid="true" @enderror>
            </div>

            <div>
                <label class="cafe-form-label" for="password">Kata sandi</label>
                <input class="cafe-form-control" id="password" name="password" type="password"
                    autocomplete="new-password" required @error('password') aria-invalid="true" @enderror>
            </div>

            <div>
                <label class="cafe-form-label" for="password_confirmation">Ulangi kata sandi</label>
                <input class="cafe-form-control" id="password_confirmation" name="password_confirmation" type="password"
                    autocomplete="new-password" required @error('password_confirmation') aria-invalid="true" @enderror>
            </div>

            <button class="cafe-button cafe-button-primary" type="submit">Daftar</button>
        </form>

        <p class="account-footnote">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
    </section>
@endsection
