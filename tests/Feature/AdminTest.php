<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/admin/posts')->assertRedirect('/login');
    }

    public function test_the_demo_account_can_sign_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->post('/login', [
            'email' => DatabaseSeeder::DEMO_EMAIL,
            'password' => DatabaseSeeder::DEMO_PASSWORD,
        ])->assertRedirect('/admin/posts');

        $this->assertAuthenticated();
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->from('/login')
            ->post('/login', ['email' => DatabaseSeeder::DEMO_EMAIL, 'password' => 'nope'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_seeding_twice_keeps_the_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        User::where('email', DatabaseSeeder::DEMO_EMAIL)->first()->update(['password' => 'a-new-password']);

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Hash::check('a-new-password', User::where('email', DatabaseSeeder::DEMO_EMAIL)->first()->password));
        $this->assertSame(1, User::count());
    }

    public function test_the_dashboard_counts_posts(): void
    {
        Post::factory()->create();
        Post::factory()->draft()->create();

        $this->actingAs(User::factory()->create())
            ->get('/admin/posts')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/posts/index')
                ->where('stats.total', 2)
                ->where('stats.published', 1)
                ->where('stats.drafts', 1));
    }

    public function test_a_post_can_be_created(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/admin/posts', ['title' => 'Hello Laravel', 'excerpt' => null, 'body' => 'Body.', 'published' => true])
            ->assertRedirect('/admin/posts');

        $post = Post::where('slug', 'hello-laravel')->firstOrFail();
        $this->assertTrue($post->user->is($user));
        $this->assertNotNull($post->published_at);
    }

    public function test_slugs_stay_unique(): void
    {
        Post::factory()->create(['slug' => 'same-title']);

        $this->actingAs(User::factory()->create())
            ->post('/admin/posts', ['title' => 'Same title', 'body' => 'Body.'])
            ->assertRedirect('/admin/posts');

        $this->assertDatabaseHas('posts', ['slug' => 'same-title-2', 'published_at' => null]);
    }

    public function test_a_post_needs_a_title_and_a_body(): void
    {
        $this->actingAs(User::factory()->create())
            ->from('/admin/posts/create')
            ->post('/admin/posts', ['title' => '', 'body' => ''])
            ->assertRedirect('/admin/posts/create')
            ->assertSessionHasErrors(['title', 'body']);
    }

    public function test_unpublishing_turns_a_post_into_a_draft(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create())
            ->putJson("/admin/posts/{$post->id}", ['title' => 'Renamed', 'body' => 'New body.', 'published' => false])
            ->assertRedirect('/admin/posts');

        $post->refresh();
        $this->assertSame('Renamed', $post->title);
        $this->assertNull($post->published_at);
    }

    public function test_a_post_can_be_deleted(): void
    {
        $post = Post::factory()->create();

        $this->actingAs(User::factory()->create())
            ->delete("/admin/posts/{$post->id}")
            ->assertRedirect('/admin/posts');

        $this->assertModelMissing($post);
    }

    public function test_the_password_command_changes_a_password(): void
    {
        $user = User::factory()->create(['email' => 'demo@cipi.sh']);

        $this->artisan('user:password', ['email' => 'DEMO@cipi.sh', '--password' => 'brand-new-secret'])
            ->assertSuccessful();

        $this->assertTrue(Hash::check('brand-new-secret', $user->fresh()->password));
    }
}
