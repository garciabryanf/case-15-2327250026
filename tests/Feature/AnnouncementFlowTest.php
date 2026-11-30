<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
    }

    public function test_a_customer_must_sign_in_and_can_read_escaped_announcements(): void
    {
        $announcement = Announcement::query()->create([
            'title' => 'Jam buka kafe',
            'body' => "Hari ini kafe buka pukul 10.00.\n<script>alert(1)</script>",
        ]);

        $this->get(route('announcements.index'))->assertRedirect(route('login'));

        $this->actingAs($this->user())->get(route('announcements.index'))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee('Hari ini kafe buka pukul 10.00.')
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_a_customer_cannot_manage_announcements(): void
    {
        $announcement = Announcement::query()->create([
            'title' => 'Jam buka kafe',
            'body' => 'Kafe buka seperti biasa.',
        ]);

        $this->actingAs($this->user())->get(route('admin.announcements.index'))->assertForbidden();
        $this->get(route('admin.announcements.create'))->assertForbidden();
        $this->get(route('admin.announcements.edit', $announcement))->assertForbidden();
        $this->post(route('admin.announcements.store'), [
            'title' => 'Judul lain',
            'body' => 'Isi lain',
        ])->assertForbidden();
        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Judul lain',
            'body' => 'Isi lain',
        ])->assertForbidden();
        $this->delete(route('admin.announcements.destroy', $announcement))->assertForbidden();

        $this->assertDatabaseCount('announcements', 1);
        $this->assertSame('Jam buka kafe', $announcement->fresh()->title);
    }

    public function test_an_admin_can_create_update_and_delete_a_text_announcement(): void
    {
        $index = route('admin.announcements.index');
        $this->actingAs($this->user('admin'))->get(route('admin.announcements.create'))->assertOk();

        $this->post(route('admin.announcements.store'), [
            'title' => 'Jam buka kafe',
            'body' => 'Kafe buka seperti biasa.',
        ])->assertRedirect($index);

        $announcement = Announcement::query()->sole();
        $this->get($index)->assertOk()->assertSee('Jam buka kafe');
        $this->get(route('admin.announcements.edit', $announcement))->assertOk();

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Perubahan jam buka',
            'body' => 'Sabtu ini kafe buka pukul 10.00.',
        ])->assertRedirect($index);

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Perubahan jam buka',
            'body' => 'Sabtu ini kafe buka pukul 10.00.',
            'image_path' => null,
        ]);

        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect($index);
        $this->assertModelMissing($announcement);
    }

    public function test_an_announcement_image_is_stored_correctly_and_requires_sign_in(): void
    {
        $announcement = $this->createAnnouncementWithImage();
        $imageUrl = route('announcements.image', $announcement);

        Storage::disk('local')->assertExists($announcement->image_path);
        $this->assertSame('Poster jam buka kafe', $announcement->image_alt);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get($imageUrl)->assertRedirect(route('login'));

        $this->actingAs($this->user())->get(route('announcements.index'))
            ->assertOk()->assertSee($imageUrl)->assertSee('Poster jam buka kafe');
        $this->get($imageUrl)->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    public function test_an_admin_cannot_store_unsupported_or_oversized_images(): void
    {
        $form = route('admin.announcements.create');
        $store = route('admin.announcements.store');
        $this->actingAs($this->user('admin'));

        foreach ([
            UploadedFile::fake()->create('catatan.txt', 5, 'text/plain'),
            UploadedFile::fake()->create('terlalu-besar.png', 2049, 'image/png'),
        ] as $image) {
            $this->from($form)->post($store, [
                'title' => 'Jam buka kafe',
                'body' => 'Kafe buka seperti biasa.',
                'image' => $image,
            ])->assertRedirect($form)->assertSessionHasErrors('image');
        }

        $this->assertDatabaseCount('announcements', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_replacing_or_deleting_an_announcement_cleans_up_its_images(): void
    {
        $announcement = $this->createAnnouncementWithImage();
        $firstPath = $announcement->image_path;
        $index = route('admin.announcements.index');

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => $announcement->title,
            'body' => $announcement->body,
            'image' => $this->image(),
            'image_alt' => 'Poster jadwal terbaru',
        ])->assertRedirect($index);

        $announcement->refresh();
        $replacementPath = $announcement->image_path;
        $this->assertNotSame($firstPath, $replacementPath);
        $this->assertSame('Poster jadwal terbaru', $announcement->image_alt);
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($replacementPath);

        $this->delete(route('admin.announcements.destroy', $announcement))->assertRedirect($index);
        Storage::disk('local')->assertMissing($replacementPath);
        $this->get(route('announcements.image', $announcement))->assertNotFound();
    }

    public function test_an_admin_can_keep_then_remove_an_image_when_editing(): void
    {
        $announcement = $this->createAnnouncementWithImage();
        $originalPath = $announcement->image_path;
        $update = route('admin.announcements.update', $announcement);
        $index = route('admin.announcements.index');

        $input = [
            'title' => 'Jam buka terbaru',
            'body' => 'Kafe buka pukul 10.00.',
            'image_alt' => 'Poster jam buka kafe',
        ];
        $this->put($update, $input)->assertRedirect($index);
        $this->assertSame($originalPath, $announcement->fresh()->image_path);
        Storage::disk('local')->assertExists($originalPath);

        $this->put($update, $input + ['remove_image' => '1'])->assertRedirect($index);
        $this->assertNull($announcement->fresh()->image_path);
        Storage::disk('local')->assertMissing($originalPath);
        $this->get(route('announcements.image', $announcement))->assertNotFound();
    }

    private function user(string $role = 'customer'): User
    {
        return User::factory()->create([
            'role' => $role,
            'approval_status' => 'approved',
        ]);
    }

    private function createAnnouncementWithImage(): Announcement
    {
        $this->actingAs($this->user('admin'))->post(route('admin.announcements.store'), [
            'title' => 'Jam buka kafe',
            'body' => 'Kafe buka seperti biasa.',
            'image' => $this->image(),
            'image_alt' => 'Poster jam buka kafe',
        ])->assertRedirect(route('admin.announcements.index'));

        return Announcement::query()->sole();
    }

    private function image(): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=', true);

        return UploadedFile::fake()->createWithContent('pengumuman.png', $content);
    }
}
