<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFixesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_as' => 1,
        ]);
    }

    private function category(User $by, array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Laravel',
            'slug' => 'laravel',
            'description' => 'desc',
            'image' => null,
            'mate_title' => 't',
            'mate_description' => 'd',
            'mate_keyword' => 'k',
            'navbar_status' => 0,
            'status' => 1,
            'created_by' => $by->id,
        ], $overrides));
    }

    private function makePost(Category $category, User $by, array $overrides = []): Post
    {
        return Post::create(array_merge([
            'category_id' => $category->id,
            'name' => 'Hello',
            'slug' => 'hello',
            'description' => '<p>Body</p>',
            'yt_iframe' => 'https://youtube.com/x',
            'meta_title' => 'mt',
            'meta_description' => 'md',
            'meta_keyword' => 'mk',
            'status' => 1,
            'created_by' => $by->id,
        ], $overrides));
    }

    public function test_delete_routes_no_longer_accept_get(): void
    {
        $admin = $this->admin();
        $other = User::create(['name' => 'U', 'email' => 'u@example.com', 'password' => bcrypt('x'), 'role_as' => 0]);

        $this->actingAs($admin)->get('/admin/delete_users/' . $other->id)->assertStatus(405);
        $this->assertDatabaseHas('users', ['id' => $other->id]);

        $this->actingAs($admin)->delete('/admin/delete_users/' . $other->id)->assertRedirect('admin/users');
        $this->assertDatabaseMissing('users', ['id' => $other->id]);
    }

    public function test_admin_cannot_delete_or_demote_themselves(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete('/admin/delete_users/' . $admin->id);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        $this->actingAs($admin)->put('/admin/edit_users/' . $admin->id, ['name' => 'Admin', 'role_as' => 0]);
        $this->assertSame(1, (int) $admin->fresh()->role_as);
    }

    public function test_user_update_keeps_password_when_left_empty(): void
    {
        $admin = $this->admin();
        $other = User::create(['name' => 'U', 'email' => 'u@example.com', 'password' => bcrypt('secret123'), 'role_as' => 0]);
        $hash = $other->password;

        $this->actingAs($admin)->put('/admin/edit_users/' . $other->id, ['name' => 'New', 'password' => '', 'role_as' => 0])
            ->assertSessionHas('message', 'User Updated Successfully');
        $this->assertSame($hash, $other->fresh()->password);
        $this->assertSame('New', $other->fresh()->name);
    }

    public function test_category_can_be_created_without_image(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/add_category', [
            'name' => 'PHP', 'slug' => 'php', 'description' => 'd',
            'mate_title' => 't', 'mate_description' => 'd', 'mate_keyword' => 'k',
        ])->assertRedirect('admin/category');
        $this->assertDatabaseHas('categories', ['slug' => 'php', 'image' => null]);
    }

    public function test_deleting_category_deletes_its_posts(): void
    {
        $admin = $this->admin();
        $category = $this->category($admin);
        $post = $this->makePost($category, $admin);

        $this->actingAs($admin)->delete('/admin/delete_category/' . $category->id);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_missing_records_return_404_instead_of_500(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->get('/admin/edit_post/999')->assertNotFound();
        $this->actingAs($admin)->get('/admin/edit_category/999')->assertNotFound();
        $this->actingAs($admin)->get('/admin/edit_users/999')->assertNotFound();
    }

    public function test_frontend_redirects_for_unknown_category_or_post(): void
    {
        $admin = $this->admin();
        $category = $this->category($admin);

        $this->get('/tutorial/nope')->assertRedirect('/');
        $this->get('/tutorial/nope/nope')->assertRedirect('/');
        $this->get('/tutorial/' . $category->slug . '/nope')->assertRedirect('/');
    }

    public function test_post_page_escapes_script_tags(): void
    {
        $admin = $this->admin();
        $category = $this->category($admin);
        $this->makePost($category, $admin, [
            'name' => '<script>alert("name")</script>',
            'description' => '<p>Safe</p><script>alert("xss")</script><img src=x onerror="alert(1)">',
        ]);

        $response = $this->get('/tutorial/laravel/hello')->assertOk();
        $response->assertSee('<p>Safe</p>', false);
        $response->assertDontSee('<script>alert("xss")</script>', false);
        $response->assertDontSee('<script>alert("name")</script>', false);
        $response->assertDontSee('onerror', false);
    }

    public function test_edit_post_form_shows_youtube_link_not_name(): void
    {
        $admin = $this->admin();
        $post = $this->makePost($this->category($admin), $admin);

        $this->actingAs($admin)->get('/admin/edit_post/' . $post->id)
            ->assertSee('value="https://youtube.com/x"', false);
    }

    public function test_post_update_keeps_original_author(): void
    {
        $admin = $this->admin();
        $author = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => bcrypt('x'), 'role_as' => 1]);
        $category = $this->category($admin);
        $post = $this->makePost($category, $author);

        $this->actingAs($admin)->put('/admin/edit_post/' . $post->id, [
            'category_id' => $category->id, 'name' => 'Edited', 'slug' => 'hello',
            'description' => 'x', 'meta_title' => 'mt',
        ])->assertRedirect('admin/post');
        $this->assertSame($author->id, (int) $post->fresh()->created_by);
    }

    public function test_admin_and_frontend_pages_render(): void
    {
        $admin = $this->admin();
        $category = $this->category($admin);
        $post = $this->makePost($category, $admin);

        foreach (['/admin/dashboard', '/admin/category', '/admin/add_category', '/admin/edit_category/' . $category->id,
            '/admin/post', '/admin/add_post', '/admin/users', '/admin/add_users', '/admin/edit_users/' . $admin->id] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->get('/')->assertOk();
        $this->get('/tutorial/laravel')->assertOk();
    }

    public function test_category_image_upload_and_replace(): void
    {
        $admin = $this->admin();
        $fields = ['name' => 'PHP', 'slug' => 'php', 'description' => 'd',
            'mate_title' => 't', 'mate_description' => 'd', 'mate_keyword' => 'k'];

        $this->actingAs($admin)->post('/admin/add_category', $fields + [
            'image' => \Illuminate\Http\UploadedFile::fake()->image('a.png'),
        ]);
        $category = Category::where('slug', 'php')->firstOrFail();
        $old = $category->image;
        $this->assertStringStartsWith('uploads/category/', $old);
        $this->assertFileExists(public_path($old));

        $this->actingAs($admin)->put('/admin/edit_category/' . $category->id, $fields + [
            'image' => \Illuminate\Http\UploadedFile::fake()->image('b.jpg'),
        ]);
        $new = $category->fresh()->image;
        $this->assertFileDoesNotExist(public_path($old));
        $this->assertFileExists(public_path($new));

        $this->actingAs($admin)->delete('/admin/delete_category/' . $category->id);
        $this->assertFileDoesNotExist(public_path($new));
    }

    public function test_category_upload_rejects_non_images(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/add_category', [
            'name' => 'PHP', 'slug' => 'php', 'description' => 'd',
            'mate_title' => 't', 'mate_description' => 'd', 'mate_keyword' => 'k',
            'image' => \Illuminate\Http\UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
        ])->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('categories', ['slug' => 'php']);
    }
}
