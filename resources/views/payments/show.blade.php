@extends('layouts.cafe')

@section('title', 'Konfirmasi pembayaran')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a class="cafe-button cafe-button-outline mb-4 bg-cafe-surface" href="{{ route('reservations.index') }}">Kembali ke reservasi saya</a>

        <section class="customer-panel" aria-labelledby="payment-title">
            <h1 id="payment-title">Konfirmasi pembayaran</h1>

            <div class="mt-5 rounded-2xl border border-cafe-border bg-cafe-panel p-4">
                <p class="font-semibold">Meja {{ $reservation->cafeTable->code }} · {{ $reservation->party_size }} tamu</p>
                <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
            </div>

            @if ($payment)
                <dl class="account-details">
                    <div>
                        <dt>Status pembayaran</dt>
                        <dd class="mt-1"><x-review-status :status="$payment->status" /></dd>
                    </div>
                    <div>
                        <dt>Nama pengirim</dt>
                        <dd>{{ $payment->payer_name }}</dd>
                    </div>
                    <div>
                        <dt>Jumlah pembayaran</dt>
                        <dd>Rp{{ number_format($payment->amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <a class="mt-3 inline-block" href="{{ route('payments.proof', $payment) }}">Unduh bukti pembayaran</a>
            @endif

            @if (! $payment || $payment->status === \App\Models\Payment::REJECTED)
                <form class="account-form" method="post" enctype="multipart/form-data"
                    action="{{ route('reservations.payments.store', $reservation) }}">
                    @csrf

                    <div>
                        <label class="cafe-form-label" for="payer_name">Nama pengirim</label>
                        <input class="cafe-form-control" id="payer_name" name="payer_name" type="text" maxlength="100"
                            value="{{ old('payer_name', $payment?->payer_name) }}" required
                            @error('payer_name') aria-invalid="true" @enderror>
                    </div>

                    <div>
                        <label class="cafe-form-label" for="amount">Jumlah pembayaran (Rp)</label>
                        <input class="cafe-form-control" id="amount" name="amount" type="number" min="1" max="{{ \App\Models\Payment::MAX_AMOUNT }}"
                            step="1" inputmode="numeric" value="{{ old('amount', $payment?->amount) }}" required
                            @error('amount') aria-invalid="true" @enderror>
                    </div>

                    <div>
                        <label class="cafe-form-label" for="proof">Bukti pembayaran</label>
                        <input class="cafe-form-control" id="proof" name="proof" type="file"
                            accept=".jpg,.jpeg,.png,.pdf" required aria-describedby="proof-help"
                            @error('proof') aria-invalid="true" @enderror>
                        <p class="mt-1 text-sm text-cafe-muted" id="proof-help">JPG, PNG, atau PDF. Maksimal 2 MB.</p>
                    </div>

                    <button class="cafe-button cafe-button-primary justify-self-start" type="submit">
                        {{ $payment ? 'Kirim ulang bukti' : 'Kirim bukti pembayaran' }}
                    </button>
                </form>
            @endif
        </section>
    </div>
@endsection
