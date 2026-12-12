<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_lists_published_posts(): void
    {
        Post::factory()->create(['title' => 'Live post']);
        Post::factory()->draft()->create(['title' => 'Hidden draft']);

        $this->get('/')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('blog/index')
                ->where('posts.total', 1)
                ->where('posts.data.0.title', 'Live post'));
    }

    public function test_a_published_post_has_its_own_page(): void
    {
        $post = Post::factory()->create(['slug' => 'hello-world']);

        $this->get('/posts/hello-world')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('blog/show')
                ->where('post.id', $post->id));
    }

    public function test_drafts_are_not_public(): void
    {
        Post::factory()->draft()->create(['slug' => 'secret']);

        $this->get('/posts/secret')->assertNotFound();
    }

    public function test_every_page_says_which_stack_serves_it(): void
    {
        $this->get('/')
            ->assertInertia(fn (Assert $page) => $page
                ->where('stack.name', config('blog.stack.name'))
                ->has('stack.details'));
    }
}
