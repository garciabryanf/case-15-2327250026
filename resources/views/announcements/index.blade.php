@extends('layouts.cafe')

@section('title', 'Pengumuman')

@section('content')
    <section class="admin-panel mx-auto max-w-4xl" aria-labelledby="announcements-title">
        <h1 id="announcements-title">Pengumuman</h1>

        @if ($announcements->isEmpty())
            <div class="empty-state">
                <p>{{ $announcements->currentPage() > 1 ? 'Halaman ini kosong.' : 'Belum ada pengumuman.' }}</p>
                @if ($announcements->currentPage() > 1)
                    <a href="{{ route('announcements.index') }}">Kembali ke halaman pertama</a>
                @endif
            </div>
        @else
            <div class="mt-6 divide-y divide-cafe-border">
                @foreach ($announcements as $announcement)
                    <article class="py-5 first:pt-0 last:pb-0" aria-labelledby="announcement-{{ $announcement->id }}">
                        <header>
                            <h2 class="wrap-break-word font-cafe-heading text-2xl font-semibold" id="announcement-{{ $announcement->id }}">
                                {{ $announcement->title }}
                            </h2>
                            <time class="text-sm text-cafe-muted" datetime="{{ $announcement->created_at->toIso8601String() }}">
                                {{ $announcement->created_at->copy()->timezone('Asia/Jakarta')->format('d/m/Y, H:i') }} WIB
                            </time>
                        </header>

                        <p class="mt-3 wrap-break-word whitespace-pre-wrap">{{ $announcement->body }}</p>

                        @if ($announcement->image_path)
                            <img class="mt-4 max-h-[32rem] w-full rounded-lg bg-cafe-panel object-contain"
                                src="{{ route('announcements.image', $announcement) }}"
                                alt="{{ $announcement->image_alt ?? '' }}" loading="lazy" decoding="async">
                        @endif


                        @if ($announcement->video_path)
                            <video class="mt-4 max-h-[32rem] w-full rounded-lg bg-cafe-panel" controls playsinline
                                preload="none" src="{{ route('announcements.video', $announcement) }}"
                                aria-label="Video pengumuman {{ $announcement->title }}">
                                Peramban tidak mendukung pemutaran video.
                            </video>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($announcements->hasPages())
                <div class="account-pagination">
                    {{ $announcements->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </section>
@endsection