@extends('layouts.admin')

@section('title', 'Verifikasi Reservasi')
@section('description', 'Tinjau pengajuan meja dan putuskan reservasi yang masih menunggu.')

@section('content')
    @if ($reservations->isEmpty())
        <div class="mt-6 rounded-2xl border border-[#b89b8e] bg-[#fdf6ed] p-4 text-sm text-[#6c5042] sm:mt-7 xl:mt-8">
            <p>Belum ada reservasi di halaman ini.</p>

            @if ($reservations->currentPage() > 1)
                <a class="inline-flex min-h-11 items-center" href="{{ route('admin.reservations.index') }}">
                    Kembali ke halaman pertama
                </a>
            @endif
        </div>
    @else
        <p class="mt-5 text-sm text-[#634638] xl:hidden" id="reservation-scroll-hint">
            Geser tabel untuk melihat kolom lainnya.
        </p>

        <div class="relative mt-3 w-full max-w-full overflow-x-auto rounded-2xl border border-[#b89b8e] xl:mt-8"
            role="region" aria-label="Tabel verifikasi reservasi" tabindex="0"
            aria-describedby="reservation-scroll-hint">
            <table class="w-full min-w-[60rem] border-collapse text-left text-sm [&_td]:border-t [&_td]:border-[#d4c0b3] [&_td]:px-4 [&_td]:py-4 [&_td]:align-middle [&_td+td]:border-l [&_th]:border-[#c5ad9f] [&_th]:px-4 [&_th]:py-3 [&_th+th]:border-l xl:[&_td]:px-5 xl:[&_th]:px-5">
                <caption class="sr-only">Daftar pengajuan reservasi meja</caption>
                <thead class="bg-[#ebddd1] text-base font-semibold">
                    <tr>
                        <th scope="col" class="w-[25%]">Pelanggan</th>
                        <th scope="col">Kode Meja</th>
                        <th scope="col" class="w-[23%]">Jadwal</th>
                        <th scope="col">Jumlah Tamu</th>
                        <th scope="col" class="min-w-[12rem]">Catatan</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="min-w-[14.25rem]">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reservations as $reservation)
                        <tr class="bg-[#fdf6ed] even:bg-[#faf0e6]">
                            <td>
                                <p class="text-base leading-snug font-semibold wrap-anywhere">{{ $reservation->user->name }}</p>
                                <p class="mt-1 text-sm wrap-anywhere text-[#6c5042]">{{ $reservation->user->email }}</p>
                            </td>
                            <td class="font-semibold wrap-anywhere">{{ $reservation->cafeTable->code }}</td>
                            <td>
                                <x-reservation-time :starts-at="$reservation->starts_at" :ends-at="$reservation->ends_at" />
                            </td>
                            <td class="tabular-nums">{{ $reservation->party_size }}</td>
                            <td class="whitespace-pre-line wrap-anywhere">{{ $reservation->catatan ?? '-' }}</td>
                            <td>
                                <div class="[&_span]:inline-flex [&_span]:rounded-xl [&_span]:px-3 [&_span]:py-1.5 [&_span]:text-sm">
                                    <x-review-status :status="$reservation->status" />
                                </div>
                            </td>
                            <td>
                                @if ($reservation->status === \App\Models\Reservation::PENDING)
                                    <form class="flex flex-wrap gap-2" method="post"
                                        action="{{ route('admin.reservations.update', $reservation) }}"
                                        aria-label="Verifikasi reservasi meja {{ $reservation->cafeTable->code }} atas nama {{ $reservation->user->name }}">
                                        @csrf
                                        @method('PATCH')

                                        <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#3d602e] bg-[#3d602e] px-3 py-2 font-semibold text-white hover:bg-[#305021]"
                                            type="submit" name="decision" value="approved">Terima</button>
                                        <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#a42d28] px-3 py-2 font-semibold text-[#a42d28] hover:bg-[#f8ded8]"
                                            type="submit" name="decision" value="rejected">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-[#6c5042]" aria-hidden="true">—</span>
                                    <span class="sr-only">Sudah diperiksa</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($reservations->hasPages())
            <div class="mt-5">
                {{ $reservations->links('pagination::tailwind') }}
            </div>
        @endif
    @endif
@endsection
