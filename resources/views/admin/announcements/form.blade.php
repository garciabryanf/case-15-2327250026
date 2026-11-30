@extends('layouts.cafe')

@section('title', $announcement ? 'Ubah pengumuman' : 'Tambah pengumuman')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a class="mb-4 inline-block" href="{{ route('admin.announcements.index') }}">Kembali ke pengumuman</a>

        <section class="admin-panel" aria-labelledby="announcement-form-title">
            <h1 id="announcement-form-title">{{ $announcement ? 'Ubah pengumuman' : 'Tambah pengumuman' }}</h1>

            <form class="account-form" method="post" enctype="multipart/form-data"
                action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
                @csrf
                @if ($announcement)
                    @method('PUT')
                @endif

                <div>
                    <label class="cafe-form-label" for="title">Judul</label>
                    <input class="cafe-form-control" id="title" name="title" type="text" maxlength="140"
                        value="{{ old('title', $announcement?->title) }}" required
                        @error('title') aria-invalid="true" @enderror>
                </div>

                <div>
                    <label class="cafe-form-label" for="body">Isi pengumuman</label>
                    <textarea class="cafe-form-control resize-y" id="body" name="body" rows="6" maxlength="5000"
                        required @error('body') aria-invalid="true" @enderror>{{ old('body', $announcement?->body) }}</textarea>
                </div>

                @if ($announcement?->image_path)
                    <div class="rounded-lg border border-cafe-border bg-cafe-panel p-3">
                        <p class="mb-2 font-semibold">Gambar saat ini</p>
                        <img class="max-h-48 w-full rounded-lg object-contain"
                            src="{{ route('announcements.image', $announcement) }}"
                            alt="{{ $announcement->image_alt ?? '' }}" decoding="async">
                        <label class="mt-3 flex min-h-11 items-center gap-2" for="remove_image">
                            <input class="size-4 accent-cafe-accent" id="remove_image" name="remove_image" type="checkbox"
                                value="1" @checked((string) old('remove_image') === '1')>
                            Hapus gambar saat ini
                        </label>
                    </div>
                @endif

                <div>
                    <label class="cafe-form-label" for="image">{{ $announcement?->image_path ? 'Ganti gambar' : 'Gambar (opsional)' }}</label>
                    <input class="cafe-form-control" id="image" name="image" type="file"
                        accept=".jpg,.jpeg,.png,.webp" aria-describedby="announcement-image-help"
                        @error('image') aria-invalid="true" @enderror>
                    <p class="mt-1 text-sm text-cafe-muted" id="announcement-image-help">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                </div>

                <div>
                    <label class="cafe-form-label" for="image_alt">Deskripsi gambar (opsional)</label>
                    <input class="cafe-form-control" id="image_alt" name="image_alt" type="text" maxlength="160"
                        value="{{ old('image_alt', $announcement?->image_alt) }}"
                        @error('image_alt') aria-invalid="true" @enderror>
                </div>

                @if ($announcement?->video_path)
                    <div class="rounded-lg border border-cafe-border bg-cafe-panel p-3">
                        <p class="mb-2 font-semibold">Video saat ini</p>
                        <video class="max-h-48 w-full rounded-lg" controls playsinline preload="metadata"
                            src="{{ route('announcements.video', $announcement) }}"
                            aria-label="Video pengumuman {{ $announcement->title }}">
                            Peramban tidak mendukung pemutaran video.
                        </video>
                        <label class="mt-3 flex min-h-11 items-center gap-2" for="remove_video">
                            <input class="size-4 accent-cafe-accent" id="remove_video" name="remove_video" type="checkbox"
                                value="1" @checked((string) old('remove_video') === '1')>
                            Hapus video saat ini
                        </label>
                    </div>
                @endif

                <div>
                    <label class="cafe-form-label" for="video">{{ $announcement?->video_path ? 'Ganti video' : 'Video (opsional)' }}</label>
                    <input class="cafe-form-control" id="video" name="video" type="file"
                        accept=".mp4,.webm" aria-describedby="announcement-video-help"
                        @error('video') aria-invalid="true" @enderror>
                    <p class="mt-1 text-sm text-cafe-muted" id="announcement-video-help">MP4 atau WebM. Maksimal 20 MB.</p>
                </div>

                <div class="decision-form">
                    <button class="cafe-button cafe-button-primary" type="submit">
                        {{ $announcement ? 'Simpan perubahan' : 'Terbitkan pengumuman' }}
                    </button>
                    <a class="cafe-button cafe-button-outline" href="{{ route('admin.announcements.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
