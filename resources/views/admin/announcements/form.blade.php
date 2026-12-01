@extends('layouts.admin')

@section('title', $announcement ? 'Ubah Pengumuman' : 'Tambah Pengumuman')

@section('content')
    <div class="mt-4 max-w-4xl">
        <a class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[#634638]"
            href="{{ route('admin.announcements.index') }}">
            <span aria-hidden="true">←</span>
            Kembali ke pengumuman
        </a>

        <form class="mt-3 grid min-w-0 gap-5" method="post" enctype="multipart/form-data"
            action="{{ $announcement ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}">
            @csrf
            @if ($announcement)
                @method('PUT')
            @endif

            <div>
                <label class="cafe-form-label" for="title">Judul</label>
                <input class="cafe-form-control" id="title" name="title" type="text" maxlength="140"
                    value="{{ old('title', $announcement?->title) }}" required
                    @error('title') aria-invalid="true" aria-describedby="announcement-title-error" @enderror>
                @error('title')
                    <p class="mt-1 text-sm text-[#a42d28]" id="announcement-title-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="cafe-form-label" for="body">Isi pengumuman</label>
                <textarea class="cafe-form-control resize-y" id="body" name="body" rows="6" maxlength="5000"
                    required @error('body') aria-invalid="true" aria-describedby="announcement-body-error" @enderror>{{ old('body', $announcement?->body) }}</textarea>
                @error('body')
                    <p class="mt-1 text-sm text-[#a42d28]" id="announcement-body-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid min-w-0 gap-4 xl:grid-cols-2 xl:items-start">
                <section class="grid min-w-0 gap-4 rounded-2xl border border-[#d4c0b3] bg-[#fdf6ed] p-4"
                    aria-labelledby="announcement-image-title">
                    <h2 class="text-base font-semibold" id="announcement-image-title">Gambar</h2>

                    @if ($announcement?->image_path)
                        <div>
                            <p class="text-sm font-semibold text-[#634638]">Gambar saat ini</p>
                            <img class="mt-2 max-h-52 w-full rounded-xl border border-[#d4c0b3] bg-[#fbf3ea] object-contain"
                                src="{{ route('announcements.image', $announcement) }}"
                                alt="{{ $announcement->image_alt ?? '' }}" decoding="async">
                            <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm" for="remove_image">
                                <input class="size-4 shrink-0 accent-cafe-accent" id="remove_image" name="remove_image"
                                    type="checkbox" value="1" @checked((string) old('remove_image') === '1')
                                    @error('remove_image') aria-invalid="true" aria-describedby="announcement-remove-image-error" @enderror>
                                Hapus gambar saat ini
                            </label>
                            @error('remove_image')
                                <p class="text-sm text-[#a42d28]" id="announcement-remove-image-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="min-w-0">
                        <label class="cafe-form-label" for="image">{{ $announcement?->image_path ? 'Ganti gambar' : 'Gambar (opsional)' }}</label>
                        <input class="cafe-form-control min-w-0 text-sm file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#ebddd1] file:px-2.5 file:py-1.5 file:font-semibold file:text-[#452b20]"
                            id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp"
                            aria-describedby="announcement-image-help{{ $errors->has('image') ? ' announcement-image-error' : '' }}"
                            @error('image') aria-invalid="true" @enderror>
                        <p class="mt-1 text-sm text-[#634638]" id="announcement-image-help">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                        @error('image')
                            <p class="mt-1 text-sm text-[#a42d28]" id="announcement-image-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="cafe-form-label" for="image_alt">Deskripsi gambar (opsional)</label>
                        <input class="cafe-form-control" id="image_alt" name="image_alt" type="text" maxlength="160"
                            value="{{ old('image_alt', $announcement?->image_alt) }}"
                            @error('image_alt') aria-invalid="true" aria-describedby="announcement-image-alt-error" @enderror>
                        @error('image_alt')
                            <p class="mt-1 text-sm text-[#a42d28]" id="announcement-image-alt-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                <section class="grid min-w-0 gap-4 rounded-2xl border border-[#d4c0b3] bg-[#fdf6ed] p-4"
                    aria-labelledby="announcement-video-title">
                    <h2 class="text-base font-semibold" id="announcement-video-title">Video</h2>

                    @if ($announcement?->video_path)
                        <div>
                            <p class="text-sm font-semibold text-[#634638]">Video saat ini</p>
                            <video class="mt-2 max-h-52 w-full rounded-xl border border-[#d4c0b3] bg-[#fbf3ea]" controls playsinline
                                preload="metadata" src="{{ route('announcements.video', $announcement) }}"
                                aria-label="Video pengumuman {{ $announcement->title }}">
                                Peramban tidak mendukung pemutaran video.
                            </video>
                            <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm" for="remove_video">
                                <input class="size-4 shrink-0 accent-cafe-accent" id="remove_video" name="remove_video"
                                    type="checkbox" value="1" @checked((string) old('remove_video') === '1')
                                    @error('remove_video') aria-invalid="true" aria-describedby="announcement-remove-video-error" @enderror>
                                Hapus video saat ini
                            </label>
                            @error('remove_video')
                                <p class="text-sm text-[#a42d28]" id="announcement-remove-video-error">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="min-w-0">
                        <label class="cafe-form-label" for="video">{{ $announcement?->video_path ? 'Ganti video' : 'Video (opsional)' }}</label>
                        <input class="cafe-form-control min-w-0 text-sm file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#ebddd1] file:px-2.5 file:py-1.5 file:font-semibold file:text-[#452b20]"
                            id="video" name="video" type="file" accept=".mp4,.webm"
                            aria-describedby="announcement-video-help{{ $errors->has('video') ? ' announcement-video-error' : '' }}"
                            @error('video') aria-invalid="true" @enderror>
                        <p class="mt-1 text-sm text-[#634638]" id="announcement-video-help">MP4 atau WebM. Maksimal 20 MB.</p>
                        @error('video')
                            <p class="mt-1 text-sm text-[#a42d28]" id="announcement-video-error">{{ $message }}</p>
                        @enderror
                    </div>
                </section>
            </div>

            <div class="flex flex-wrap gap-2 border-t border-[#d4c0b3] pt-4">
                <button class="cafe-button border-[#78503e] bg-[#78503e] text-white hover:bg-[#634030]" type="submit">
                    {{ $announcement ? 'Simpan perubahan' : 'Terbitkan pengumuman' }}
                </button>
                <a class="cafe-button border-[#a48271] text-[#452b20] hover:bg-[#eee0d3]"
                    href="{{ route('admin.announcements.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
