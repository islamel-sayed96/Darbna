<?php

namespace Tests\Feature;

use App\Models\Reel;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReelsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_reels_index_requires_login(): void
    {
        $this->get(route('reels.index'))->assertRedirect(route('login'));
    }

    public function test_reels_index_page_shows_coming_soon_for_a_logged_in_student(): void
    {
        $student = User::role('student')->first();
        Reel::create(['type' => 'link', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'is_published' => true, 'position' => 1]);

        $this->actingAs($student)->get(route('reels.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('ComingSoon'));
    }

    public function test_reels_index_shows_real_content_for_admin(): void
    {
        $admin = User::role('admin')->first();
        Reel::create(['type' => 'link', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'is_published' => true, 'position' => 1]);

        $this->actingAs($admin)->get(route('reels.index'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Reels/Index'));
    }

    public function test_only_published_reels_are_shown_to_admin(): void
    {
        $admin = User::role('admin')->first();
        Reel::create(['title' => 'منشور', 'type' => 'link', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'is_published' => true, 'position' => 1]);
        Reel::create(['title' => 'مخفي', 'type' => 'link', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'is_published' => false, 'position' => 2]);

        $response = $this->actingAs($admin)->get(route('reels.index'));

        $response->assertInertia(fn ($page) => $page
            ->has('reels', 1)
            ->where('reels.0.title', 'منشور')
        );
    }

    public function test_a_student_cannot_add_a_reel(): void
    {
        $student = User::role('student')->first();

        $this->actingAs($student)->post(route('admin.reels.store'), [
            'type' => 'link',
            'video_url' => 'https://youtu.be/aqz-KE-bpKQ',
        ])->assertForbidden();
    }

    public function test_admin_can_add_a_reel_via_link(): void
    {
        $admin = User::role('admin')->first();

        $this->actingAs($admin)->post(route('admin.reels.store'), [
            'title' => 'ريل تجريبي',
            'type' => 'link',
            'video_url' => 'https://youtube.com/shorts/aqz-KE-bpKQ',
        ])->assertRedirect();

        $this->assertDatabaseHas('reels', [
            'title' => 'ريل تجريبي',
            'type' => 'link',
            'video_url' => 'https://youtube.com/shorts/aqz-KE-bpKQ',
        ]);
    }

    public function test_admin_can_upload_a_reel_video_file(): void
    {
        Storage::fake('public');

        $admin = User::role('admin')->first();

        $this->actingAs($admin)->post(route('admin.reels.store'), [
            'type' => 'file',
            'video' => UploadedFile::fake()->create('reel.mp4', 500, 'video/mp4'),
        ])->assertRedirect();

        $reel = Reel::firstOrFail();
        $this->assertSame('file', $reel->type);
        Storage::disk('public')->assertExists($reel->video_path);
    }

    public function test_admin_can_toggle_a_reels_published_state(): void
    {
        $admin = User::role('admin')->first();
        $reel = Reel::create(['type' => 'link', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ', 'is_published' => true, 'position' => 1]);

        $this->actingAs($admin)->put(route('admin.reels.update', $reel), [
            'is_published' => false,
        ])->assertRedirect();

        $this->assertFalse($reel->refresh()->is_published);
    }

    public function test_admin_can_delete_a_reel_and_its_file(): void
    {
        Storage::fake('public');

        $admin = User::role('admin')->first();
        $reel = Reel::create([
            'type' => 'file',
            'video_path' => 'reels/sample.mp4',
            'is_published' => true,
            'position' => 1,
        ]);
        Storage::disk('public')->put($reel->video_path, 'fake video content');

        $this->actingAs($admin)->delete(route('admin.reels.destroy', $reel))
            ->assertRedirect();

        $this->assertDatabaseMissing('reels', ['id' => $reel->id]);
        Storage::disk('public')->assertMissing('reels/sample.mp4');
    }

    public function test_youtube_shorts_link_is_detected_for_embedding(): void
    {
        $admin = User::role('admin')->first();
        Reel::create([
            'title' => 'شورتس',
            'type' => 'link',
            'video_url' => 'https://youtube.com/shorts/aqz-KE-bpKQ',
            'is_published' => true,
            'position' => 1,
        ]);

        $response = $this->actingAs($admin)->get(route('reels.index'));

        $response->assertInertia(fn ($page) => $page
            ->where('reels.0.youtube_id', 'aqz-KE-bpKQ')
        );
    }
}
