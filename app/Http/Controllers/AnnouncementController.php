<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        return view('announcements.index', [
            'announcements' => Announcement::latest('id')->paginate(9),
        ]);
    }

    public function image(Announcement $announcement): StreamedResponse
    {
        $path = $announcement->image_path;
        $disk = Storage::disk('local');

        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function video(Announcement $announcement): BinaryFileResponse
    {
        $path = $announcement->video_path;
        $disk = Storage::disk('local');

        abort_unless($path && $disk->exists($path), 404);

        $mimeType = match (pathinfo($path, PATHINFO_EXTENSION)) {
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            default => abort(404),
        };

        return new BinaryFileResponse($disk->path($path), 200, [
            'Cache-Control' => 'private, no-store',
            'Content-Type' => $mimeType,
            'X-Content-Type-Options' => 'nosniff',
        ], false);
    }
}
