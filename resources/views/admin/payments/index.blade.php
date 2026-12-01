@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('description', 'Periksa bukti transfer sebelum menerima pembayaran.')

@section('content')
    @if ($payments->isEmpty())
        <div class="mt-6 rounded-2xl border border-[#b89b8e] bg-[#fdf6ed] p-4 text-sm text-[#6c5042] sm:mt-7 xl:mt-8">
            <p>Belum ada konfirmasi pembayaran di halaman ini.</p>

            @if ($payments->currentPage() > 1)
                <a class="inline-flex min-h-11 items-center" href="{{ route('admin.payments.index') }}">
                    Kembali ke halaman pertama
                </a>
            @endif
        </div>
    @else
        <p class="mt-5 text-sm text-[#634638] md:hidden" id="payment-scroll-hint">
            Geser tabel untuk melihat kolom lainnya.
        </p>

        <div class="mt-3 max-w-full overflow-x-auto rounded-2xl border border-[#b89b8e] md:mt-7 xl:mt-8"
            role="region" aria-label="Tabel verifikasi pembayaran" tabindex="0" aria-describedby="payment-scroll-hint">
            <table class="w-full min-w-[46rem] border-collapse text-left text-sm [&_td]:border-t [&_td]:border-[#d4c0b3] [&_td]:px-4 [&_td]:py-4 [&_td]:align-middle [&_td+td]:border-l [&_th]:border-[#c5ad9f] [&_th]:px-4 [&_th]:py-3 [&_th+th]:border-l xl:[&_td]:px-5 xl:[&_th]:px-5">
                <caption class="sr-only">Daftar konfirmasi pembayaran</caption>
                <thead class="bg-[#ebddd1] text-base font-semibold">
                    <tr>
                        <th scope="col" class="w-[20%]">Pelanggan</th>
                        <th scope="col" class="w-[24%]">Reservasi</th>
                        <th scope="col" class="w-[16%]">Nominal</th>
                        <th scope="col" class="w-[15%]">Status</th>
                        <th scope="col" class="w-[25%]">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $payment)
                        @php($reservation = $payment->reservation)

                        <tr class="bg-[#fdf6ed] even:bg-[#faf0e6]">
                            <td>
                                <p class="text-base leading-snug font-semibold wrap-anywhere">{{ $reservation->user->name }}</p>
                                <p class="mt-1 text-sm wrap-anywhere text-[#6c5042]">{{ $reservation->user->email }}</p>
                            </td>
                            <td>
                                <p class="text-base leading-snug font-semibold">Meja {{ $reservation->cafeTable->code }}</p>
                                <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
                            </td>
                            <td>
                                <p class="text-base font-semibold whitespace-nowrap tabular-nums">
                                    Rp{{ number_format($payment->amount, 0, ',', '.') }}
                                </p>
                                <p class="mt-1 text-sm wrap-anywhere text-[#6c5042]">Pengirim {{ $payment->payer_name }}</p>
                            </td>
                            <td>
                                <div class="[&_span]:inline-flex [&_span]:rounded-xl [&_span]:px-3 [&_span]:py-1.5 [&_span]:text-sm">
                                    <x-review-status :status="$payment->status" />
                                </div>
                            </td>
                            <td>
                                <a class="inline-flex min-h-11 items-center gap-2 font-semibold whitespace-nowrap text-[#54352a] underline underline-offset-4 hover:text-[#893b2c]"
                                    href="{{ route('payments.proof', $payment) }}"
                                    aria-label="Unduh bukti pembayaran dari {{ $payment->payer_name }}">
                                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M12 3v12m-4-4 4 4 4-4M4 16v4h16v-4" />
                                    </svg>
                                    Unduh bukti
                                </a>

                                @if ($payment->status === \App\Models\Payment::PENDING)
                                    <form class="mt-1 flex flex-wrap gap-2" method="post"
                                        action="{{ route('admin.payments.update', $payment) }}"
                                        aria-label="Verifikasi pembayaran reservasi {{ $reservation->id }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#3d602e] bg-[#3d602e] px-3 py-2 font-semibold text-white hover:bg-[#305021]"
                                            type="submit" name="decision" value="approved">Terima</button>
                                        <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#a42d28] px-3 py-2 font-semibold text-[#a42d28] hover:bg-[#f8ded8]"
                                            type="submit" name="decision" value="rejected">Tolak</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($payments->hasPages())
        <div class="mt-5">
            {{ $payments->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
