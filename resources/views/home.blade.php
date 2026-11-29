@extends('layouts.cafe')

@section('title', 'Beranda')

@section('content')
    <section class="home-panel" aria-labelledby="home-title">
        <div>
            <h1 id="home-title">Reservasi Meja Kafe</h1>
            <p class="page-description">Siapkan akun pelanggan untuk reservasi meja kafe.</p>

            <div class="home-actions">
                @guest
                    <a class="btn cafe-button cafe-button-primary" href="{{ route('register') }}">Daftar akun</a>
                    <a class="btn cafe-button cafe-button-outline" href="{{ route('login') }}">Masuk</a>
                @else
                    @can('review-accounts')
                        <a class="btn cafe-button cafe-button-primary" href="{{ route('admin.accounts.index') }}">Verifikasi akun</a>
                    @else
                        <a class="btn cafe-button cafe-button-primary" href="{{ route('account.status') }}">Lihat status akun</a>
                    @endcan
                @endguest
            </div>
        </div>

        @guest
            <aside class="home-note" aria-labelledby="home-note-title">
                <h2 id="home-note-title">Sebelum reservasi</h2>
                <p>Daftar sebagai pelanggan. Setelah itu, masuk untuk memantau hasil verifikasi akun oleh admin.</p>
            </aside>
        @endguest
    </section>
@endsection
