<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VideoCommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_comment_on_another_users_video()
    {
        $video = Video::factory()->for(User::factory())->create();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('comments.store', $video), [
            'body' => 'Väga hea video!',
        ])->assertRedirect(route('videos.show', $video))->assertSessionHas('status');

        $this->assertDatabaseHas('comments', [
            'body' => 'Väga hea video!',
            'user_id' => $user->id,
            'video_id' => $video->id,
        ]);
        $this->withoutVite()->get(route('videos.show', $video))
            ->assertOk()->assertSeeText('Väga hea video!')->assertSeeText($user->name);
    }

    public function test_a_guest_cannot_save_a_comment()
    {
        $video = Video::factory()->for(User::factory())->create();

        $this->post(route('comments.store', $video), ['body' => 'Guest comment'])
            ->assertRedirect(route('login'));
        $this->assertDatabaseCount('comments', 0);
        $this->withoutVite()->get(route('videos.show', $video))
            ->assertSeeText('to add a comment.')
            ->assertDontSee('name="body"', false);
    }

    /** @dataProvider invalidBodies */
    public function test_invalid_comments_are_not_saved($body)
    {
        $video = Video::factory()->for(User::factory())->create();

        $this->actingAs(User::factory()->create())->from(route('videos.show', $video))
            ->post(route('comments.store', $video), ['body' => $body])
            ->assertRedirect(route('videos.show', $video))->assertSessionHasErrors('body');
        $this->assertDatabaseCount('comments', 0);
    }

    public function invalidBodies(): array
    {
        return [
            'empty' => [''],
            'whitespace' => ['   '],
            'too long' => [str_repeat('a', 5001)],
            'array' => [['not a string']],
        ];
    }

    public function test_validation_keeps_the_text_and_shows_an_error()
    {
        $video = Video::factory()->for(User::factory())->create();
        $body = str_repeat('a', 5001);

        $this->withoutVite()->actingAs(User::factory()->create())
            ->from(route('videos.show', $video))
            ->post(route('comments.store', $video), ['body' => $body])
            ->assertSessionHasInput('body', $body);
        $this->get(route('videos.show', $video))
            ->assertOk()->assertSee('id="body-error"', false)->assertSeeText($body);
    }

    public function test_the_user_and_video_cannot_be_overridden_in_the_form()
    {
        $owner = User::factory()->create();
        $user = User::factory()->create();
        $video = Video::factory()->for($owner)->create();
        $otherVideo = Video::factory()->for($owner)->create();

        $this->actingAs($user)->post(route('comments.store', $video), [
            'body' => 'Test comment',
            'user_id' => $owner->id,
            'video_id' => $otherVideo->id,
        ])->assertRedirect(route('videos.show', $video));

        $this->assertDatabaseHas('comments', [
            'body' => 'Test comment', 'user_id' => $user->id, 'video_id' => $video->id,
        ]);
        $this->assertDatabaseCount('comments', 1);
    }

    public function test_a_missing_video_cannot_receive_a_comment()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('comments.store', 999), ['body' => 'Test comment'])
            ->assertNotFound();
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_comments_are_escaped_and_belong_to_the_current_video()
    {
        $user = User::factory()->create();
        $video = Video::factory()->for($user)->create();
        $otherVideo = Video::factory()->for($user)->create();
        $body = '<script>alert("test")</script>';
        Comment::factory()->for($user)->for($video)->create(['body' => $body]);
        Comment::factory()->for($user)->for($otherVideo)->create(['body' => 'Other video comment']);

        $this->withoutVite()->get(route('videos.show', $video))
            ->assertOk()->assertSee($body)->assertDontSee($body, false)
            ->assertDontSeeText('Other video comment');
    }
}
