@extends('layouts.cafe')

@section('title', 'Verifikasi akun')

@section('content')
    <section class="admin-panel" aria-labelledby="verification-title">
        <h1 id="verification-title">Verifikasi akun</h1>
        <p class="page-description">Tinjau pendaftaran pelanggan yang masih menunggu verifikasi.</p>

        @if ($accounts->isEmpty())
            <div class="empty-state">
                <p>Tidak ada pendaftaran yang menunggu verifikasi.</p>
                @if ($accounts->currentPage() > 1)
                    <a href="{{ route('admin.accounts.index') }}">Kembali ke halaman pertama</a>
                @endif
            </div>
        @else
            <div class="account-table-wrap" role="region" aria-label="Daftar pendaftaran" tabindex="0">
                <table class="account-table">
                    <thead>
                        <tr>
                            <th scope="col">Pelanggan</th>
                            <th scope="col">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accounts as $account)
                            <tr>
                                <th scope="row">
                                    <span class="account-table-name">{{ $account->name }}</span>
                                    <span class="account-table-email">{{ $account->email }}</span>
                                </th>
                                <td>
                                    <form class="decision-form" method="post" action="{{ route('admin.accounts.update', $account) }}" aria-label="Verifikasi akun {{ $account->email }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="cafe-button cafe-button-primary" type="submit" name="decision" value="approved">Terima</button>
                                        <button class="cafe-button cafe-button-outline" type="submit" name="decision" value="rejected">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($accounts->hasPages())
                <div class="account-pagination">
                    {{ $accounts->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </section>
@endsection
