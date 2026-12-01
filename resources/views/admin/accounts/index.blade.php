@extends('layouts.admin')

@section('title', 'Verifikasi Akun')
@section('description', 'Tinjau pendaftaran pelanggan yang menunggu keputusan.')

@section('content')
    @if ($accounts->isEmpty())
        <div class="mt-6 rounded-2xl border border-[#b89b8e] bg-[#fdf6ed] p-4 text-sm text-[#6c5042] sm:mt-7 xl:mt-8">
            <p>Tidak ada pendaftaran yang menunggu verifikasi.</p>

            @if ($accounts->currentPage() > 1)
                <a class="inline-flex min-h-11 items-center" href="{{ route('admin.accounts.index') }}">
                    Kembali ke halaman pertama
                </a>
            @endif
        </div>
    @else
        <p class="mt-5 text-sm text-[#634638] md:hidden" id="registration-scroll-hint">
            Geser tabel untuk melihat kolom lainnya.
        </p>

        <div class="mt-3 max-w-full overflow-x-auto rounded-2xl border border-[#b89b8e] md:mt-7 xl:mt-8"
            role="region" aria-label="Tabel verifikasi akun" tabindex="0"
            aria-describedby="registration-scroll-hint">
            <table class="w-full min-w-[41rem] border-collapse text-left text-sm [&_td]:border-t [&_td]:border-[#d4c0b3] [&_td]:px-4 [&_td]:py-4 [&_td]:align-middle [&_td+td]:border-l [&_th]:border-[#c5ad9f] [&_th]:px-4 [&_th]:py-3 [&_th+th]:border-l xl:[&_td]:px-5 xl:[&_th]:px-5">
                <caption class="sr-only">Pendaftaran pelanggan yang menunggu verifikasi</caption>
                <thead class="bg-[#ebddd1] text-base font-semibold">
                    <tr>
                        <th scope="col" class="w-[26%]">Nama pelanggan</th>
                        <th scope="col" class="w-[27%]">Email</th>
                        <th scope="col" class="w-[21%]">Waktu pendaftaran</th>
                        <th scope="col" class="min-w-[13.5rem]">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($accounts as $account)
                        @php($registeredAt = $account->created_at?->timezone('Asia/Jakarta'))

                        <tr class="bg-[#fdf6ed] even:bg-[#faf0e6]">
                            <td class="text-base font-semibold wrap-anywhere">{{ $account->name }}</td>
                            <td class="wrap-anywhere text-[#6c5042]">{{ $account->email }}</td>
                            <td class="text-[#6c5042]">
                                @if ($registeredAt)
                                    <time datetime="{{ $registeredAt->toIso8601String() }}">
                                        {{ $registeredAt->format('d/m/Y, H:i') }} WIB
                                    </time>
                                @else
                                    <span aria-label="Waktu pendaftaran belum tercatat">—</span>
                                @endif
                            </td>
                            <td>
                                <form class="flex flex-wrap gap-2" method="post"
                                    action="{{ route('admin.accounts.update', $account) }}"
                                    aria-label="Verifikasi pendaftaran {{ $account->name }}">
                                    @csrf
                                    @method('PATCH')

                                    <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#3d602e] bg-[#3d602e] px-3 py-2 font-semibold text-white hover:bg-[#305021]"
                                        type="submit" name="decision" value="approved">Terima</button>
                                    <button class="min-h-11 min-w-[5.5rem] cursor-pointer rounded-lg border border-[#a42d28] px-3 py-2 font-semibold text-[#a42d28] hover:bg-[#f8ded8]"
                                        type="submit" name="decision" value="rejected">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if ($accounts->hasPages())
        <div class="mt-5">
            {{ $accounts->links('pagination::tailwind') }}
        </div>
    @endif
@endsection
