@extends('layouts.cafe')

@section('title', 'Reservasi meja')

@section('content')
    <div class="grid items-start gap-6 lg:grid-cols-[minmax(17rem,22rem)_minmax(0,1fr)]">
        <section class="customer-panel min-w-0" aria-labelledby="reservation-title">
            <h1 id="reservation-title">Reservasi meja</h1>
            <p class="page-description" id="reservation-duration">Satu reservasi berlaku selama {{ \App\Models\Reservation::DURATION_MINUTES }} menit. Jam yang dipilih menggunakan WIB.</p>

            @if ($tables->isEmpty())
                <p class="empty-state">Belum ada meja yang dapat dipilih.</p>
            @else
                <form class="account-form" method="post" action="{{ route('reservations.store') }}"
                    aria-describedby="reservation-duration">
                    @csrf

                    <div>
                        <label class="cafe-form-label" for="cafe_table_id">Meja</label>
                        <select class="cafe-form-control" id="cafe_table_id" name="cafe_table_id" required
                            @error('cafe_table_id') aria-invalid="true" @enderror>
                            <option value="">Pilih meja</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" @selected((string) old('cafe_table_id') === (string) $table->id)>
                                    Meja {{ $table->code }} · {{ $table->capacity }} orang
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <label class="cafe-form-label" for="date">Tanggal</label>
                            <input class="cafe-form-control" id="date" name="date" type="date"
                                min="{{ now(\App\Models\Reservation::TIMEZONE)->toDateString() }}" value="{{ old('date') }}"
                                required @error('date') aria-invalid="true" @enderror>
                        </div>
                        <div class="min-w-0">
                            <label class="cafe-form-label" for="start_time">Jam mulai</label>
                            <input class="cafe-form-control" id="start_time" name="start_time" type="time"
                                value="{{ old('start_time') }}" required @error('start_time') aria-invalid="true" @enderror>
                        </div>
                    </div>

                    <div>
                        <label class="cafe-form-label" for="party_size">Jumlah tamu</label>
                        <input class="cafe-form-control" id="party_size" name="party_size" type="number"
                            min="1" value="{{ old('party_size', 1) }}"
                            required @error('party_size') aria-invalid="true" aria-describedby="party-size-error" @enderror>
                        @error('party_size')
                            <p class="mt-1 text-sm font-semibold text-red-700" id="party-size-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="cafe-form-label" for="catatan">Catatan (opsional)</label>
                        <textarea class="cafe-form-control" id="catatan" name="catatan" rows="3" maxlength="500"
                            placeholder="Permintaan khusus, misalnya meja dekat jendela"
                            @error('catatan') aria-invalid="true" @enderror>{{ old('catatan') }}</textarea>
                    </div>

                    <button class="cafe-button cafe-button-primary" type="submit">Ajukan reservasi</button>
                </form>
            @endif
        </section>

        <section class="customer-panel min-w-0" aria-labelledby="reservations-heading">
            <h2 class="text-2xl font-bold tracking-tight" id="reservations-heading">Reservasi saya</h2>

            @if ($reservations->isEmpty())
                <div class="empty-state">
                    <p>Belum ada reservasi di halaman ini.</p>
                    @if ($reservations->currentPage() > 1)
                        <a href="{{ route('reservations.index') }}">Kembali ke halaman pertama</a>
                    @endif
                </div>
            @else
                <ul class="mt-4 divide-y divide-cafe-border border-y border-cafe-border" role="list">
                    @foreach ($reservations as $reservation)
                        <li class="flex flex-wrap items-start justify-between gap-3 py-4">
                            <div>
                                <p class="font-semibold">Meja {{ $reservation->cafeTable->code }} · {{ $reservation->party_size }} tamu</p>
                                <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
                            </div>
                            <x-review-status :status="$reservation->status" />

                            @if ($reservation->status === \App\Models\Reservation::APPROVED)
                                <div class="flex w-full flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                                    <a href="{{ route('reservations.payments.show', $reservation) }}">
                                        {{ $reservation->latestPayment ? 'Lihat pembayaran' : 'Konfirmasi pembayaran' }}
                                    </a>
                                    @if ($reservation->latestPayment)
                                        <span class="inline-flex items-center gap-2">
                                            Pembayaran <x-review-status :status="$reservation->latestPayment->status" />
                                        </span>
                                    @endif
                                </div>
                            @endif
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
    </div>
@endsection
