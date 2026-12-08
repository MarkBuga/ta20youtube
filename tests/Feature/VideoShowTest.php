<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_can_view_a_video()
    {
        $video = Video::factory()->for(User::factory())->create();

        $this->withoutVite()->get(route('videos.show', $video))
            ->assertOk()
            ->assertViewIs('videos.show')
            ->assertSeeText($video->title)
            ->assertSeeText($video->description)
            ->assertSeeText($video->user->name)
            ->assertSee($video->path);
    }

    public function test_the_video_list_links_to_the_video_page()
    {
        $user = User::factory()->create();
        $video = Video::factory()->for($user)->create();

        $this->withoutVite()->actingAs($user)->get(route('videos.index'))
            ->assertOk()
            ->assertSee('href="'.route('videos.show', $video).'"', false);
    }

    public function test_existing_public_links_open_the_same_video_page()
    {
        $video = Video::factory()->for(User::factory())->create();

        $this->get(route('public.video', $video))
            ->assertRedirect(route('videos.show', $video));
    }

    public function test_a_missing_video_returns_not_found()
    {
        $this->get(route('videos.show', 999))->assertNotFound();
    }

    public function test_the_create_route_still_opens_the_form()
    {
        $this->withoutVite()->actingAs(User::factory()->create())
            ->get(route('videos.create'))->assertOk()->assertViewIs('videos.create');
    }
}
