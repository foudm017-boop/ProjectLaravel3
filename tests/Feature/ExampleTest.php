<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_index_renders_when_database_is_empty(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('لا توجد مقالات مطابقة حالياً.');
    }

    public function test_post_page_renders_with_related_data(): void
    {
        $post = Post::factory()->create();

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_dashboard_renders_with_empty_statistics(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('لوحة الإحصائيات')
            ->assertSee('0');
    }
}
