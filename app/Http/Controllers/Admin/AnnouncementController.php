<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::latest('id')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $details = $this->validatedDetails($request);
        $imagePath = $videoPath = null;

        try {
            $imagePath = $this->storeMedia($request, 'image', 'announcement-images', 'Gambar');
            $videoPath = $this->storeMedia($request, 'video', 'announcement-videos', 'Video');

            Announcement::create([
                ...$details,
                'image_path' => $imagePath,
                'image_alt' => $imagePath ? ($details['image_alt'] ?? null) : null,
                'video_path' => $videoPath,
            ]);
        } catch (Throwable $error) {
            $this->deleteMedia($imagePath, $videoPath);
            throw $error;
        }

        return to_route('admin.announcements.index')->with('status', 'Pengumuman berhasil diterbitkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', ['announcement' => $announcement]);
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $details = $this->validatedDetails($request);
        $replacementImage = $replacementVideo = null;

        try {
            $replacementImage = $this->storeMedia($request, 'image', 'announcement-images', 'Gambar');
            $replacementVideo = $this->storeMedia($request, 'video', 'announcement-videos', 'Video');

            $previousMedia = DB::transaction(function () use ($request, $announcement, $details, $replacementImage, $replacementVideo): array {
                $current = Announcement::query()->lockForUpdate()->findOrFail($announcement->id);
                $originalImage = $current->image_path;
                $originalVideo = $current->video_path;
                $imagePath = $replacementImage ?? ($request->boolean('remove_image') ? null : $originalImage);
                $videoPath = $replacementVideo ?? ($request->boolean('remove_video') ? null : $originalVideo);
                $imageAlt = $imagePath === $originalImage ? $current->image_alt : null;

                if (array_key_exists('image_alt', $details)) {
                    $imageAlt = $details['image_alt'];
                }

                $current->update([
                    ...$details,
                    'image_path' => $imagePath,
                    'image_alt' => $imagePath ? $imageAlt : null,
                    'video_path' => $videoPath,
                ]);

                return [
                    $imagePath === $originalImage ? null : $originalImage,
                    $videoPath === $originalVideo ? null : $originalVideo,
                ];
            });
        } catch (Throwable $error) {
            $this->deleteMedia($replacementImage, $replacementVideo);
            throw $error;
        }

        $this->deleteMedia(...$previousMedia);

        return to_route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $previousMedia = DB::transaction(function () use ($announcement): array {
            $current = Announcement::query()->lockForUpdate()->findOrFail($announcement->id);
            $media = [$current->image_path, $current->video_path];
            $current->delete();

            return $media;
        });

        $this->deleteMedia(...$previousMedia);

        return to_route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function validatedDetails(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'body' => ['required', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.Announcement::MAX_IMAGE_KILOBYTES],
            'image_alt' => ['nullable', 'string', 'max:160'],
            'remove_image' => ['sometimes', 'boolean'],
            'video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:'.Announcement::MAX_VIDEO_KILOBYTES],
            'remove_video' => ['sometimes', 'boolean'],
        ], [
            'image.image' => 'Pilih gambar dalam format JPG, PNG, atau WEBP.',
            'image.mimes' => 'Pilih gambar dalam format JPG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'video.mimetypes' => 'Pilih video dalam format MP4 atau WebM.',
            'video.max' => 'Ukuran video maksimal 20 MB.',
        ]);

        return Arr::only($validated, ['title', 'body', 'image_alt']);
    }

    private function storeMedia(Request $request, string $field, string $directory, string $label): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        $path = Storage::disk('local')->putFile($directory, $request->file($field), 'private');

        if ($path === false) {
            Log::warning("Penyimpanan media pengumuman gagal: {$field}.");

            throw ValidationException::withMessages([$field => "{$label} gagal disimpan. Silakan coba lagi."]);
        }

        return $path;
    }

    private function deleteMedia(?string ...$paths): void
    {
        foreach ($paths as $path) {
            if ($path && ! Storage::disk('local')->delete($path)) {
                Log::warning('Media lama dari pengumuman gagal dihapus.');
            }
        }
    }
}
