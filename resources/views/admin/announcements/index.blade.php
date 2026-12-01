@extends('layouts.admin')

@section('title', 'Kelola Pengumuman')
@section('description', 'Pengumuman yang diterbitkan tampil di halaman pelanggan.')

@section('content')
    <div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2">
        <a class="cafe-button border-[#78503e] bg-[#78503e] text-white hover:bg-[#634030]"
            href="{{ route('admin.announcements.create') }}">Tambah pengumuman</a>
        <a class="inline-flex min-h-11 items-center text-sm font-semibold text-[#634638]"
            href="{{ route('announcements.index') }}">Lihat tampilan pelanggan</a>
    </div>

    @if ($announcements->isEmpty())
        <div class="mt-5 rounded-2xl border border-[#b89b8e] bg-[#fdf6ed] p-4 text-sm text-[#6c5042]">
            <p>{{ $announcements->currentPage() > 1 ? 'Halaman ini kosong.' : 'Belum ada pengumuman.' }}</p>

            @if ($announcements->currentPage() > 1)
                <a class="inline-flex min-h-11 items-center" href="{{ route('admin.announcements.index') }}">
                    Kembali ke halaman pertama
                </a>
            @endif
        </div>
    @else
        <p class="mt-5 text-sm text-[#634638] md:hidden" id="announcement-scroll-hint">
            Geser tabel untuk melihat tindakan.
        </p>

        <div class="mt-3 max-w-full overflow-x-auto rounded-2xl border border-[#b89b8e] md:mt-6"
            role="region" aria-label="Daftar pengumuman" aria-describedby="announcement-scroll-hint" tabindex="0">
            <table class="w-full min-w-[40rem] border-collapse text-left text-sm [&_td]:border-t [&_td]:border-[#d4c0b3] [&_td]:px-4 [&_td]:py-4 [&_td]:align-top [&_td+td]:border-l [&_th]:border-[#c5ad9f] [&_th]:px-4 [&_th]:py-3 [&_th+th]:border-l xl:[&_td]:px-5 xl:[&_th]:px-5">
                <caption class="sr-only">Pengumuman yang tersedia di halaman pelanggan</caption>
                <thead class="bg-[#ebddd1] text-base font-semibold">
                    <tr>
                        <th scope="col" class="w-[56%]">Pengumuman</th>
                        <th scope="col" class="w-[22%]">Tanggal terbit</th>
                        <th scope="col" class="min-w-[12rem]">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($announcements as $announcement)
                        @php($publishedAt = $announcement->created_at?->copy()->timezone('Asia/Jakarta'))

                        <tr class="bg-[#fdf6ed] even:bg-[#faf0e6]">
                            <td>
                                <p class="text-base font-semibold wrap-anywhere">{{ $announcement->title }}</p>
                                <p class="mt-1 wrap-anywhere text-[#6c5042]">
                                    {{ \Illuminate\Support\Str::limit($announcement->body, 160) }}
                                </p>
                            </td>
                            <td class="text-[#6c5042]">
                                @if ($publishedAt)
                                    <time datetime="{{ $publishedAt->toIso8601String() }}">
                                        {{ $publishedAt->format('d/m/Y, H:i') }} WIB
                                    </time>
                                @else
                                    <span aria-label="Tanggal terbit belum tercatat">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-2">
                                    <a class="cafe-button border-[#a48271] text-[#452b20] hover:bg-[#eee0d3]"
                                        href="{{ route('admin.announcements.edit', $announcement) }}"
                                        aria-label="Ubah {{ $announcement->title }}">Ubah</a>
                                    <form method="post" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                        onsubmit="return window.confirm('Hapus pengumuman ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="cafe-button border-[#a42d28] text-[#a42d28] hover:bg-[#f8ded8]"
                                            type="submit" aria-label="Hapus {{ $announcement->title }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if ($announcements->hasPages())
            <div class="account-pagination">
                {{ $announcements->links('pagination::tailwind') }}
            </div>
        @endif
    @endif
@endsection
