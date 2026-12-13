<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ContentAndFormsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    private function category(array $overrides = []): Category
    {
        return Category::create(array_merge([
            'name' => 'Laravel', 'slug' => 'laravel', 'description' => 'd',
            'meta_title' => 't', 'meta_description' => 'd', 'meta_keyword' => 'k',
            'navbar_status' => 0, 'status' => 1, 'created_by' => $this->admin->id,
        ], $overrides));
    }

    private function makePost(Category $category, array $overrides = []): Post
    {
        return Post::create(array_merge([
            'category_id' => $category->id, 'name' => 'Hello', 'slug' => 'hello',
            'description' => '<p>Body</p>', 'meta_title' => 'Hello SEO',
            'status' => 1, 'created_by' => $this->admin->id,
        ], $overrides));
    }

    private function postFields(Category $category, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $category->id, 'name' => 'Hello', 'slug' => 'hello',
            'description' => 'body', 'meta_title' => 'Hello SEO', 'status' => 'on',
        ], $overrides);
    }

    public function test_post_body_keeps_images_code_tables_and_youtube(): void
    {
        $png = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
        $this->makePost($this->category(), ['description' => implode('', [
            '<h2>Heading</h2>',
            '<img src="' . $png . '" style="width: 50%;">',
            '<img src="/uploads/posts/photo.jpg">',
            '<pre><code>if (a &lt; b) {' . "\n" . '    return;' . "\n" . '}</code></pre>',
            '<table class="table table-bordered"><tbody><tr><td>Cell</td></tr></tbody></table>',
            '<iframe frameborder="0" src="//www.youtube.com/embed/dQw4w9WgXcQ" width="640" height="360" class="note-video-clip"></iframe>',
        ])]);

        $html = $this->get('/tutorial/laravel/hello')->assertOk()->getContent();

        $this->assertStringContainsString('<h2>Heading</h2>', $html);
        $this->assertStringContainsString('src="' . $png . '"', $html);
        $this->assertStringContainsString('src="/uploads/posts/photo.jpg"', $html);
        $this->assertStringContainsString("<pre><code>if (a &lt; b) {\n    return;\n}</code></pre>", $html);
        $this->assertStringContainsString('<td>Cell</td>', $html);
        $this->assertStringContainsString('src="//www.youtube.com/embed/dQw4w9WgXcQ"', $html);
    }

    public function test_post_body_still_removes_dangerous_markup(): void
    {
        $this->makePost($this->category(), ['description' => implode('', [
            '<p>ok</p><script>alert(1)</script>',
            '<img src="x" onerror="alert(2)">',
            '<a href="javascript:alert(3)">bad link</a>',
            '<img src="data:text/html;base64,PHNjcmlwdD5hbGVydCg0KTwvc2NyaXB0Pg==">',
            '<iframe src="https://evil.example.com/page"></iframe>',
            '<p style="position:fixed;background:url(javascript:alert(5))">styled</p>',
        ])]);

        $html = $this->get('/tutorial/laravel/hello')->assertOk()->getContent();
        $body = substr($html, strpos($html, 'post_description'));

        foreach (['alert(1)', 'onerror', 'javascript:', 'data:text/html', 'evil.example.com', 'position:fixed'] as $bad) {
            $this->assertStringNotContainsString($bad, $body, "Found {$bad}");
        }
        $this->assertStringContainsString('<p>ok</p>', $body);
    }

    public function test_youtube_field_is_embedded_on_the_post_page(): void
    {
        $this->makePost($this->category(), ['yt_iframe' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ&t=10']);

        $this->get('/tutorial/laravel/hello')
            ->assertSee('src="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"', false);
    }

    public function test_youtube_field_only_accepts_youtube(): void
    {
        $category = $this->category();

        $this->actingAs($this->admin)->post('/admin/add_post', $this->postFields($category, ['yt_iframe' => 'https://evil.example.com']))
            ->assertSessionHasErrors('yt_iframe');

        $this->actingAs($this->admin)->post('/admin/add_post', $this->postFields($category, [
            'yt_iframe' => '<iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ"></iframe>',
        ]))->assertSessionHasNoErrors();
    }

    public function test_post_slug_must_be_unique_within_its_category(): void
    {
        $laravel = $this->category();
        $php = $this->category(['name' => 'PHP', 'slug' => 'php']);
        $existing = $this->makePost($laravel);

        $this->actingAs($this->admin)->post('/admin/add_post', $this->postFields($laravel, ['slug' => 'Hello']))
            ->assertSessionHasErrors('slug');
        $this->actingAs($this->admin)->post('/admin/add_post', $this->postFields($php))
            ->assertSessionHasNoErrors();

        // Saving a post without changing its slug is allowed.
        $this->actingAs($this->admin)->put('/admin/edit_post/' . $existing->id, $this->postFields($laravel))
            ->assertSessionHasNoErrors();
    }

    public function test_category_slug_must_be_unique(): void
    {
        $category = $this->category();
        $fields = ['name' => 'Other', 'slug' => 'Laravel', 'description' => 'd',
            'meta_title' => 't', 'meta_description' => 'd', 'meta_keyword' => 'k'];

        $this->actingAs($this->admin)->post('/admin/add_category', $fields)->assertSessionHasErrors('slug');
        $this->actingAs($this->admin)->put('/admin/edit_category/' . $category->id, $fields)->assertSessionHasNoErrors();
    }

    public function test_post_category_must_exist(): void
    {
        $this->actingAs($this->admin)->post('/admin/add_post', $this->postFields($this->category(), ['category_id' => 999]))
            ->assertSessionHasErrors('category_id');
    }

    public function test_edit_post_form_shows_real_slug_and_meta_title(): void
    {
        $post = $this->makePost($this->category(), ['name' => 'My Post', 'slug' => 'custom-slug', 'meta_title' => 'Custom SEO']);

        $this->actingAs($this->admin)->get('/admin/edit_post/' . $post->id)
            ->assertSee('value="custom-slug"', false)
            ->assertSee('value="Custom SEO"', false);
    }

    public function test_forms_keep_input_after_validation_error(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/add_post')
            ->followingRedirects()
            ->post('/admin/add_post', ['name' => 'Kept title', 'slug' => 'kept'])
            ->assertSee('value="Kept title"', false);
    }

    public function test_editor_image_upload(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/upload_image', [
            'image' => UploadedFile::fake()->image('photo.png'),
        ], ['Accept' => 'application/json'])->assertOk();

        $url = $response->json('url');
        $this->assertStringContainsString('/uploads/posts/', $url);
        $path = public_path(parse_url($url, PHP_URL_PATH));
        $this->assertFileExists($path);
        File::delete($path);

        $this->actingAs($this->admin)->post('/admin/upload_image', [
            'image' => UploadedFile::fake()->create('shell.php', 1, 'application/x-php'),
        ], ['Accept' => 'application/json'])->assertStatus(422);
    }

    public function test_editor_image_upload_requires_admin(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/admin/upload_image', [
            'image' => UploadedFile::fake()->image('photo.png'),
        ])->assertRedirect('/home');
    }

    public function test_navbar_shows_categories_marked_for_navbar(): void
    {
        $this->category(['name' => 'InNavbar', 'slug' => 'in-navbar', 'navbar_status' => 1]);
        $this->category(['name' => 'NotInNavbar', 'slug' => 'not-in-navbar', 'navbar_status' => 0]);
        $this->category(['name' => 'HiddenNavbar', 'slug' => 'hidden-navbar', 'navbar_status' => 1, 'status' => 0]);

        $html = $this->get('/about')->assertOk()->getContent();
        $nav = substr($html, 0, strpos($html, '</nav>'));

        $this->assertStringContainsString('InNavbar', $nav);
        $this->assertStringNotContainsString('NotInNavbar', $nav);
        $this->assertStringNotContainsString('HiddenNavbar', $nav);
    }

    public function test_dashboard_shows_counts(): void
    {
        $category = $this->category();
        $this->makePost($category);
        $this->makePost($category, ['slug' => 'two', 'status' => 0]);

        $this->actingAs($this->admin)->get('/admin/dashboard')->assertOk()
            ->assertSee('Hidden Posts')->assertDontSee('Danger Card');
    }

    public function test_make_admin_command(): void
    {
        $user = User::factory()->create(['email' => 'someone@example.com']);

        $this->artisan('app:make-admin', ['email' => 'someone@example.com'])->assertSuccessful();
        $this->assertSame(1, (int) $user->fresh()->role_as);

        $this->artisan('app:make-admin', ['email' => 'new@example.com'])
            ->expectsQuestion('Name', 'New Admin')
            ->expectsQuestion('Password (at least 8 characters)', 'secret-password')
            ->assertSuccessful();
        $this->assertSame(1, (int) User::where('email', 'new@example.com')->value('role_as'));
    }

    public function test_schema_uses_fixed_column_names(): void
    {
        $this->assertTrue(Schema::hasColumns('categories', ['meta_title', 'meta_description', 'meta_keyword']));
        $this->assertFalse(Schema::hasColumn('categories', 'mate_title'));
        $this->assertFalse(Schema::hasTable('password_resets'));
        $this->assertTrue(Schema::hasTable('password_reset_tokens'));
    }

    public function test_public_pages_render(): void
    {
        $this->makePost($this->category());

        foreach (['/', '/about', '/tutorial/laravel', '/tutorial/laravel/hello', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
