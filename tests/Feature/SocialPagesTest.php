<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\FriendRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SocialPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_welcome_page_is_the_linkup_landing_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('A feed of people you actually know.')
            ->assertSee(route('register'))
            ->assertDontSee('Laravel has an incredibly rich ecosystem');
    }

    public function test_welcome_page_points_logged_in_users_to_their_feed(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertOk()
            ->assertSee('Open your feed');
    }

    public function test_feed_shows_friends_posts_with_likes_and_comments(): void
    {
        [$me, $friend, $stranger] = User::factory()->count(3)->create();
        FriendRequest::create(['sender_id' => $friend->id, 'receiver_id' => $me->id, 'status' => 'accepted']);

        $post = Post::create(['user_id' => $friend->id, 'content' => 'Friend post']);
        Post::create(['user_id' => $stranger->id, 'content' => 'Stranger post']);
        Comment::create(['user_id' => $me->id, 'post_id' => $post->id, 'content' => 'Nice one']);
        $post->likes()->create(['user_id' => $me->id]);

        $this->actingAs($me)->get('/feed')
            ->assertOk()
            ->assertSee('Friend post')
            ->assertSee('Nice one')
            ->assertSee('aria-pressed="true"', false)
            ->assertDontSee('Stranger post');
    }

    public function test_discover_shows_everyones_posts(): void
    {
        $me = User::factory()->create();
        Post::create(['user_id' => User::factory()->create()->id, 'content' => 'Hello everyone']);

        $this->actingAs($me)->get('/posts')->assertOk()->assertSee('Hello everyone');
    }

    public function test_search_lists_someone_who_sent_me_a_request_with_accept_and_decline(): void
    {
        $me = User::factory()->create();
        $sender = User::factory()->create(['username' => 'salma']);
        $request = FriendRequest::create(['sender_id' => $sender->id, 'receiver_id' => $me->id]);

        $this->actingAs($me)->get('/users/search?q=sal')
            ->assertOk()
            ->assertSee(route('friends.accept', $request))
            ->assertSee(route('friends.decline', $request));
    }

    public function test_empty_search_shows_the_prompt(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/users/search?q=')
            ->assertOk()
            ->assertSee('Who are you looking for?');
    }

    public function test_guests_can_view_a_public_profile(): void
    {
        $user = User::factory()->create(['name' => 'Youssef Benali']);
        Post::create(['user_id' => $user->id, 'content' => 'Bookshelf done']);

        $this->get(route('profile.show', $user))
            ->assertOk()
            ->assertSee('Youssef Benali')
            ->assertSee('Bookshelf done');
    }

    public function test_friend_requests_page_renders_pending_requests(): void
    {
        $me = User::factory()->create();
        $sender = User::factory()->create(['name' => 'Salma Amrani']);
        FriendRequest::create(['sender_id' => $sender->id, 'receiver_id' => $me->id]);

        $this->actingAs($me)->get('/friends/requests')->assertOk()->assertSee('Salma Amrani');
    }

    public function test_sending_a_request_back_accepts_the_incoming_one(): void
    {
        [$me, $other] = User::factory()->count(2)->create();
        $incoming = FriendRequest::create(['sender_id' => $other->id, 'receiver_id' => $me->id]);

        $this->actingAs($me)->post(route('friends.send', $other))->assertRedirect();

        $this->assertSame('accepted', $incoming->fresh()->status);
        $this->assertSame(1, FriendRequest::count());
    }

    public function test_a_declined_request_can_be_sent_again(): void
    {
        [$me, $other] = User::factory()->count(2)->create();
        $request = FriendRequest::create(['sender_id' => $me->id, 'receiver_id' => $other->id, 'status' => 'declined']);

        $this->actingAs($me)->post(route('friends.send', $other));

        $this->assertSame('pending', $request->fresh()->status);
    }

    public function test_registration_requires_a_valid_username(): void
    {
        $this->post('/register', [
            'name' => 'No Username',
            'username' => 'has spaces',
            'email' => 'nouser@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('username');

        $this->assertGuest();
    }
}
