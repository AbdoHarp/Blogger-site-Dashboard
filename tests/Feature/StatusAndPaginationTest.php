<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StatusAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::create([
            'name' => 'Admin', 'email' => 'admin@example.com',
            'password' => bcrypt('password'), 'role_as' => 1,
        ]);
    }

    private function category(string $slug, int $status = 1): Category
    {
        return Category::create([
            'name' => ucfirst($slug), 'slug' => $slug, 'description' => 'd',
            'meta_title' => 't', 'meta_description' => 'd', 'meta_keyword' => 'k',
            'navbar_status' => 0, 'status' => $status, 'created_by' => $this->admin->id,
        ]);
    }

    private function makePost(Category $category, string $slug, int $status = 1): Post
    {
        return Post::create([
            'category_id' => $category->id, 'name' => 'Post ' . $slug, 'slug' => $slug,
            'description' => 'body', 'meta_title' => 'mt',
            'status' => $status, 'created_by' => $this->admin->id,
        ]);
    }

    public function test_checked_status_checkbox_publishes_a_post(): void
    {
        $category = $this->category('laravel');
        $base = ['category_id' => $category->id, 'description' => 'x', 'meta_title' => 'mt'];

        $this->actingAs($this->admin)->post('/admin/add_post', $base + ['name' => 'Visible', 'slug' => 'visible', 'status' => 'on']);
        $this->actingAs($this->admin)->post('/admin/add_post', $base + ['name' => 'Hidden', 'slug' => 'hidden']);

        $this->assertSame(1, (int) Post::where('slug', 'visible')->value('status'));
        $this->assertSame(0, (int) Post::where('slug', 'hidden')->value('status'));

        $this->get('/tutorial/laravel/visible')->assertOk();
        $this->get('/tutorial/laravel/hidden')->assertRedirect('/');
        $this->get('/')->assertSee('Visible')->assertDontSee('>Hidden<', false);
    }

    public function test_hidden_category_is_not_shown(): void
    {
        $hidden = $this->category('secret', 0);
        $this->makePost($hidden, 'inside');

        $this->get('/tutorial/secret')->assertRedirect('/');
        $this->get('/tutorial/secret/inside')->assertRedirect('/');
        $this->get('/')->assertDontSee('Post inside');
    }

    public function test_admin_list_shows_published_and_hidden_labels(): void
    {
        $category = $this->category('laravel');
        $this->makePost($category, 'a', 1);
        $this->makePost($category, 'b', 0);

        $this->actingAs($this->admin)->get('/admin/post')
            ->assertSee('Published')->assertSee('Hidden')->assertDontSee('Hiddin');
    }

    public function test_create_forms_publish_by_default(): void
    {
        $this->actingAs($this->admin)->get('/admin/add_post')
            ->assertSee('name="status" id="status" checked', false);
        $this->actingAs($this->admin)->get('/admin/add_category')
            ->assertSee('name="status" id="status" checked', false);
    }

    public function test_status_migration_flips_existing_rows(): void
    {
        $migration = require database_path('migrations/2026_12_13_100000_flip_status_to_mean_published.php');
        $category = $this->category('laravel');
        $visible = $this->makePost($category, 'v', 1);
        $hidden = $this->makePost($category, 'h', 0);

        // Roll back to the old meaning (1 = hidden), then migrate up again.
        $migration->down();
        $this->assertSame(0, (int) DB::table('posts')->where('id', $visible->id)->value('status'));
        $migration->up();
        $this->assertSame(1, (int) DB::table('posts')->where('id', $visible->id)->value('status'));
        $this->assertSame(0, (int) DB::table('posts')->where('id', $hidden->id)->value('status'));
    }

    public function test_category_page_is_paginated(): void
    {
        $category = $this->category('laravel');
        foreach (range(1, 12) as $i) {
            $p = $this->makePost($category, 'post-' . $i);
            $p->created_at = now()->subMinutes(100 - $i);
            $p->save();
        }

        $page1 = $this->get('/tutorial/laravel')->assertOk();
        $page1->assertSee('Post post-12')->assertDontSee('Post post-2<', false);
        $page1->assertSee('?page=2', false);

        $this->get('/tutorial/laravel?page=2')->assertOk()
            ->assertSee('Post post-1<', false)->assertSee('Post post-2<', false);
    }

    public function test_admin_lists_are_paginated_and_searchable(): void
    {
        $category = $this->category('laravel');
        foreach (range(1, 20) as $i) {
            $this->makePost($category, 'p' . $i);
        }

        $this->actingAs($this->admin)->get('/admin/post')->assertOk()->assertSee('?page=2', false);
        $this->actingAs($this->admin)->get('/admin/post?search=p17')->assertOk()
            ->assertSee('Post p17')->assertDontSee('Post p16');
        $this->actingAs($this->admin)->get('/admin/users?search=admin@')->assertOk()->assertSee('admin@example.com');
        $this->actingAs($this->admin)->get('/admin/category?search=lara')->assertOk()->assertSee('Laravel');
    }
}
