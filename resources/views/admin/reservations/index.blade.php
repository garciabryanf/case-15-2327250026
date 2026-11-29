@extends('layouts.cafe')

@section('title', 'Verifikasi reservasi')

@section('content')
    <section class="admin-panel" aria-labelledby="reservation-review-title">
        <h1 id="reservation-review-title">Verifikasi reservasi</h1>
        <p class="page-description">Tinjau pengajuan meja dan putuskan reservasi yang masih menunggu.</p>

        @if ($reservations->isEmpty())
            <div class="empty-state">
                <p>Belum ada reservasi di halaman ini.</p>
                @if ($reservations->currentPage() > 1)
                    <a href="{{ route('admin.reservations.index') }}">Kembali ke halaman pertama</a>
                @endif
            </div>
        @else
            <ul class="mt-5 divide-y divide-cafe-border border-y border-cafe-border" role="list">
                @foreach ($reservations as $reservation)
                    <li class="grid gap-3 py-4 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.25fr)_auto] sm:items-start">
                        <div class="min-w-0">
                            <p class="account-table-name font-semibold">{{ $reservation->user->name }}</p>
                            <p class="account-table-email">{{ $reservation->user->email }}</p>
                        </div>
                        <div>
                            <p class="font-semibold">Meja {{ $reservation->cafeTable->code }} · {{ $reservation->party_size }} tamu</p>
                            <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
                        </div>
                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                            <x-reservation-status :status="$reservation->status" />

                            @if ($reservation->status === \App\Models\Reservation::PENDING)
                                <form class="decision-form" method="post" action="{{ route('admin.reservations.update', $reservation) }}"
                                    aria-label="Verifikasi reservasi meja {{ $reservation->cafeTable->code }} atas nama {{ $reservation->user->name }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="cafe-button cafe-button-primary" type="submit" name="decision" value="approved">Terima</button>
                                    <button class="cafe-button cafe-button-outline" type="submit" name="decision" value="rejected">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($reservations->hasPages())
                <div class="account-pagination">
                    {{ $reservations->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </section>
@endsection
