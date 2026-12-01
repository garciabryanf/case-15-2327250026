@extends('layouts.cafe')

@section('title', 'Beranda')

@section('content')
    <section @class(['home-panel', 'home-panel-with-note' => auth()->guest()]) aria-labelledby="home-title">
        <div>
            <h1 id="home-title">Reservasi Meja Kafe</h1>
            <p class="page-description">Ajukan reservasi meja dan pantau statusnya dari akun pelanggan.</p>

            <div class="home-actions">
                @guest
                    <a class="cafe-button cafe-button-primary" href="{{ route('register') }}">Daftar akun</a>
                    <a class="cafe-button cafe-button-outline" href="{{ route('login') }}">Masuk</a>
                @else
                    @can('access-admin')
                        <a class="cafe-button cafe-button-primary" href="{{ route('admin.accounts.index') }}">Verifikasi akun</a>
                        <a class="cafe-button cafe-button-outline" href="{{ route('admin.reservations.index') }}">Verifikasi reservasi</a>
                        <a class="cafe-button cafe-button-outline" href="{{ route('admin.payments.index') }}">Verifikasi pembayaran</a>
                    @elsecan('make-reservations')
                        <a class="cafe-button cafe-button-primary" href="{{ route('reservations.index') }}">Reservasi meja</a>
                    @else
                        <a class="cafe-button cafe-button-primary" href="{{ route('account.status') }}">Lihat status akun</a>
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
