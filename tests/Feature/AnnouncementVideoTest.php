<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementVideoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_an_uploaded_video_can_be_played_in_ranges_after_sign_in(): void
    {
        $content = 'video-untuk-tes';
        $this->actingAs($this->admin())->post(route('admin.announcements.store'), [
            'title' => 'Video kafe',
            'body' => 'Video suasana kafe.',
            'video' => UploadedFile::fake()->createWithContent('kafe.mp4', $content)->mimeType('video/mp4'),
        ])->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::query()->sole();
        Storage::disk('local')->assertExists($announcement->video_path);
        $this->assertStringStartsWith('announcement-videos/', $announcement->video_path);

        $url = route('announcements.video', $announcement);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get($url)->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get(route('announcements.index'))
            ->assertOk()->assertSee($url);
        $this->get($url)->assertOk()
            ->assertHeader('Content-Type', 'video/mp4')
            ->assertHeader('Accept-Ranges', 'bytes');
        $this->get($url, ['Range' => 'bytes=0-4'])
            ->assertStatus(206)
            ->assertHeader('Content-Range', 'bytes 0-4/'.strlen($content));
    }

    public function test_an_admin_can_keep_replace_remove_and_delete_a_video(): void
    {
        $this->actingAs($this->admin());
        $input = ['title' => 'Info kafe', 'body' => 'Detail acara.'];
        $index = route('admin.announcements.index');

        $this->post(route('admin.announcements.store'), $input + ['video' => $this->webm()])->assertRedirect($index);
        $announcement = Announcement::query()->sole();
        $firstPath = $announcement->video_path;
        $update = route('admin.announcements.update', $announcement);

        $this->put($update, $input)->assertRedirect($index);
        $this->assertSame($firstPath, $announcement->fresh()->video_path);

        $this->put($update, $input + ['video' => $this->webm()])->assertRedirect($index);
        $secondPath = $announcement->fresh()->video_path;
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('local')->assertMissing($firstPath);

        $this->put($update, $input + ['remove_video' => '1'])->assertRedirect($index);
        $this->assertNull($announcement->fresh()->video_path);
        Storage::disk('local')->assertMissing($secondPath);

        $this->put($update, $input + ['video' => $this->webm()])->assertRedirect($index);
        $thirdPath = $announcement->fresh()->video_path;
        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect($index);
        Storage::disk('local')->assertMissing($thirdPath);
    }

    public function test_unsupported_or_oversized_video_is_rejected(): void
    {
        $this->actingAs($this->admin());

        foreach ([
            UploadedFile::fake()->create('catatan.txt', 5, 'text/plain'),
            UploadedFile::fake()->create('terlalu-besar.mp4', 20481, 'video/mp4'),
        ] as $video) {
            $this->from(route('admin.announcements.create'))
                ->post(route('admin.announcements.store'), [
                    'title' => 'Info kafe',
                    'body' => 'Detail acara.',
                    'video' => $video,
                ])->assertRedirect(route('admin.announcements.create'))->assertSessionHasErrors('video');
        }

        $this->assertDatabaseCount('announcements', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'approval_status' => 'approved',
        ]);
    }

    private function webm(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('kafe.webm', 'isi-video')->mimeType('video/webm');
    }
}
