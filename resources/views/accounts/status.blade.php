@extends('layouts.cafe')

@section('title', 'Status akun')

@section('content')
    @php
        [$label, $statusClass, $message] = match ($account->approval_status) {
            'approved' => ['Diterima', 'approval-approved', 'Admin telah menyetujui akunmu.'],
            'rejected' => ['Ditolak', 'approval-rejected', 'Admin telah menolak pendaftaran akunmu.'],
            default => ['Menunggu verifikasi', 'approval-pending', 'Admin akan meninjau pendaftaran akunmu. Kamu dapat mengecek hasilnya di halaman ini.'],
        };
    @endphp

    <section class="account-card" aria-labelledby="status-title">
        <h1 id="status-title">Status akun</h1>
        <p class="approval-badge {{ $statusClass }}">{{ $label }}</p>
        <p class="page-description">{{ $message }}</p>

        <dl class="account-details">
            <div>
                <dt>Nama lengkap</dt>
                <dd>{{ $account->name }}</dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $account->email }}</dd>
            </div>
        </dl>

        @can('make-reservations')
            <a class="cafe-button cafe-button-primary mt-5" href="{{ route('reservations.index') }}">Reservasi meja</a>
        @endcan
    </section>
@endsection
