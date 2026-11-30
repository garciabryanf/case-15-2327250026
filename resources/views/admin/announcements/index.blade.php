@extends('layouts.cafe')

@section('title', 'Kelola pengumuman')

@section('content')
    <section class="admin-panel" aria-labelledby="announcement-admin-title">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <h1 id="announcement-admin-title">Kelola pengumuman</h1>
            <a class="cafe-button cafe-button-primary" href="{{ route('admin.announcements.create') }}">Tambah pengumuman</a>
        </div>

        <a class="mt-4 inline-block" href="{{ route('announcements.index') }}">Lihat tampilan pelanggan</a>

        @if ($announcements->isEmpty())
            <div class="empty-state">
                <p>{{ $announcements->currentPage() > 1 ? 'Halaman ini kosong.' : 'Belum ada pengumuman.' }}</p>
                @if ($announcements->currentPage() > 1)
                    <a href="{{ route('admin.announcements.index') }}">Kembali ke halaman pertama</a>
                @endif
            </div>
        @else
            <ul class="mt-5 divide-y divide-cafe-border border-y border-cafe-border" role="list">
                @foreach ($announcements as $announcement)
                    <li class="grid gap-4 py-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-start">
                        <div class="min-w-0">
                            <h2 class="account-table-name text-lg font-semibold">{{ $announcement->title }}</h2>
                            <time class="text-sm text-cafe-muted" datetime="{{ $announcement->created_at->toIso8601String() }}">
                                {{ $announcement->created_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y, H:i') }} WIB
                            </time>
                            <p class="mt-1 wrap-break-word">{{ \Illuminate\Support\Str::limit($announcement->body, 160) }}</p>
                        </div>

                        <div class="decision-form">
                            <a class="cafe-button cafe-button-outline" href="{{ route('admin.announcements.edit', $announcement) }}"
                                aria-label="Ubah {{ $announcement->title }}">Ubah</a>
                            <form method="post" action="{{ route('admin.announcements.destroy', $announcement) }}"
                                onsubmit="return window.confirm('Hapus pengumuman ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="cafe-button cafe-button-outline" type="submit"
                                    aria-label="Hapus {{ $announcement->title }}">Hapus</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>

            @if ($announcements->hasPages())
                <div class="account-pagination">
                    {{ $announcements->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </section>
@endsection
