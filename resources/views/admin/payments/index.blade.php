@extends('layouts.cafe')

@section('title', 'Verifikasi pembayaran')

@section('content')
    <section class="admin-panel" aria-labelledby="payment-review-title">
        <h1 id="payment-review-title">Verifikasi pembayaran</h1>

        @if ($payments->isEmpty())
            <div class="empty-state">
                <p>Belum ada konfirmasi pembayaran di halaman ini.</p>
                @if ($payments->currentPage() > 1)
                    <a href="{{ route('admin.payments.index') }}">Kembali ke halaman pertama</a>
                @endif
            </div>
        @else
            <ul class="mt-5 divide-y divide-cafe-border border-y border-cafe-border" role="list">
                @foreach ($payments as $payment)
                    @php($reservation = $payment->reservation)

                    <li class="grid gap-4 py-4 md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] md:items-start">
                        <div class="min-w-0">
                            <p class="account-table-name font-semibold">{{ $reservation->user->name }}</p>
                            <p class="account-table-email">{{ $reservation->user->email }}</p>
                            <p class="mt-2 text-sm font-semibold">Meja {{ $reservation->cafeTable->code }}</p>
                            <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
                        </div>

                        <div class="min-w-0">
                            <p class="font-semibold">Rp{{ number_format($payment->amount, 0, ',', '.') }}</p>
                            <p class="account-table-name text-sm text-cafe-muted">Pengirim {{ $payment->payer_name }}</p>
                            <a class="mt-2 inline-block" href="{{ route('payments.proof', $payment) }}"
                                aria-label="Unduh bukti pembayaran dari {{ $payment->payer_name }}">Unduh bukti</a>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 md:justify-end">
                            <x-review-status :status="$payment->status" />

                            @if ($payment->status === \App\Models\Payment::PENDING)
                                <form class="decision-form" method="post" action="{{ route('admin.payments.update', $payment) }}"
                                    aria-label="Verifikasi pembayaran reservasi {{ $reservation->id }}">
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

            @if ($payments->hasPages())
                <div class="account-pagination">
                    {{ $payments->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </section>
@endsection
