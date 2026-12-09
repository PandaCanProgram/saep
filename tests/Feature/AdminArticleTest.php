<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminArticleTest extends TestCase
{
    use LazilyRefreshDatabase;

    /** @return array<string, array{string, string}> */
    public static function contentTypes(): array
    {
        return ['blog' => ['blogs', 'blogs'], 'news' => ['news', 'news'], 'announcement' => ['announcements', 'announcements']];
    }

    #[DataProvider('contentTypes')]
    public function test_admin_can_create_edit_publish_and_delete_each_post_type(string $type, string $category): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);
        $this->get(route('admin.articles.create', ['type' => $type]))->assertOk()
            ->assertDontSee('name="author_name"', false)->assertDontSee('name="category"', false)
            ->assertDontSee('name="slug"', false)->assertDontSee('name="published_at"', false);
        $data = $this->postData(['type' => $type]);
        $this->post(route('admin.articles.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
        $article = Article::query()->where('slug', 'an-aerospace-update')->sole();
        $this->assertNull($article->published_at);
        $this->assertSame($category, $article->category);
        $this->assertSame($admin->name, $article->author_name);
        $this->get(route('articles.show', $article))->assertNotFound();
        $this->get(route('admin.articles.edit', $article))->assertOk()->assertSee('An aerospace update');
        $this->get(route('admin.articles.preview', $article))->assertOk()->assertSee('Administrator preview');

        $this->put(route('admin.articles.update', $article), [...$data, 'title' => 'Updated society story', 'status' => 'published'])->assertSessionHasNoErrors()->assertRedirect();
        $article->refresh();
        $this->assertSame('an-aerospace-update', $article->slug);
        $this->assertNotNull($article->published_at);
        $this->get(route('articles.show', $article))->assertOk()->assertSee('Updated society story');
        $this->get(route('admin.articles.index', ['type' => $type]))->assertOk()->assertSee('Updated society story');
        $this->delete(route('admin.articles.destroy', $article))->assertRedirect(route('admin.articles.index', ['type' => $type]));
        $this->assertModelMissing($article);
        $this->get(route('articles.show', $article))->assertNotFound();
    }

    public function test_published_post_is_visible_immediately_without_a_publication_date(): void
    {
        $this->travelTo('2026-12-09 02:30:00');
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.articles.store'), $this->postData(['status' => 'published']))->assertSessionHasNoErrors();
        $article = Article::query()->sole();
        $this->assertSame('2026-12-09 02:30:00', $article->published_at->format('Y-m-d H:i:s'));
        $this->get(route('articles.show', $article))->assertOk();
        $this->get(route('home'))->assertOk()->assertSee($article->title);
    }

    public function test_editing_preserves_existing_author_category_address_and_publication_date(): void
    {
        $this->travelTo('2026-12-09 02:30:00');
        $article = Article::factory()->published()->create(['slug' => 'original-story', 'author_name' => 'Original author', 'category' => 'research', 'published_at' => '2026-11-01 04:00:00']);
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.articles.update', $article), $this->postData(['title' => 'A revised title', 'status' => 'published', 'slug' => 'unwanted-new-address', 'author_name' => 'Different author', 'category' => 'news', 'published_at' => '2030-01-01T09:00']))->assertSessionHasNoErrors()->assertRedirect(route('admin.articles.edit', $article));

        $article->refresh();
        $this->assertSame('A revised title', $article->title);
        $this->assertSame('original-story', $article->slug);
        $this->assertSame('Original author', $article->author_name);
        $this->assertSame('research', $article->category);
        $this->assertSame('2026-11-01 04:00:00', $article->published_at->format('Y-m-d H:i:s'));
        $this->get(route('articles.show', $article))->assertOk()->assertSee('A revised title');
    }

    public function test_removed_fields_cannot_override_automatic_post_details(): void
    {
        $this->travelTo('2026-12-09 02:30:00');
        $admin = User::factory()->admin()->create(['name' => 'SAEP Editor']);
        $this->actingAs($admin)->post(route('admin.articles.store'), $this->postData(['status' => 'published', 'slug' => '../invalid', 'author_name' => 'Somebody else', 'category' => 'news', 'published_at' => '2030-01-01T09:00']))->assertSessionHasNoErrors();
        $article = Article::query()->sole();
        $this->assertSame('an-aerospace-update', $article->slug);
        $this->assertSame('SAEP Editor', $article->author_name);
        $this->assertSame('blogs', $article->category);
        $this->assertSame('2026-12-09 02:30:00', $article->published_at->format('Y-m-d H:i:s'));
    }

    public function test_repeated_titles_receive_distinct_addresses(): void
    {
        Article::factory()->create(['slug' => 'an-aerospace-update']);
        Article::factory()->create(['slug' => 'an-aerospace-update-2']);
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.articles.store'), $this->postData())->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('articles', ['title' => 'An aerospace update', 'slug' => 'an-aerospace-update-3']);
    }

    public function test_titles_without_letters_receive_a_valid_address(): void
    {
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.articles.store'), $this->postData(['title' => '!!!']))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseHas('articles', ['title' => '!!!', 'slug' => 'post']);
    }

    public function test_unpublishing_removes_a_post_from_public_pages(): void
    {
        $article = Article::factory()->published()->create(['slug' => 'an-aerospace-update', 'category' => 'engineering']);
        $this->actingAs(User::factory()->admin()->create())->put(route('admin.articles.update', $article), $this->postData())->assertSessionHasNoErrors();
        $this->assertNull($article->fresh()->published_at);
        $this->get(route('articles.show', $article))->assertNotFound();
    }

    public function test_cover_image_can_be_uploaded_replaced_removed_and_served(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.articles.store'), $this->postData(['image' => UploadedFile::fake()->image('cover.jpg', 600, 400)]))->assertSessionHasNoErrors();
        $article = Article::query()->sole();
        $firstImage = $article->image;
        Storage::disk('public')->assertExists(substr($firstImage, 6));
        $this->get('/'.$firstImage)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->put(route('admin.articles.update', $article), $this->postData(['image' => UploadedFile::fake()->image('new-cover.png', 600, 400)]))->assertSessionHasNoErrors();
        $newImage = $article->fresh()->image;
        $this->assertNotSame($firstImage, $newImage);
        Storage::disk('public')->assertMissing(substr($firstImage, 6));
        Storage::disk('public')->assertExists(substr($newImage, 6));
        $this->put(route('admin.articles.update', $article), $this->postData(['remove_image' => true]))->assertSessionHasNoErrors();
        $this->assertNull($article->fresh()->image);
        Storage::disk('public')->assertMissing(substr($newImage, 6));
        $this->get('/'.$newImage)->assertNotFound();
    }

    public function test_deleting_a_post_removes_its_uploaded_image(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.articles.store'), $this->postData(['image' => UploadedFile::fake()->image('cover.webp')]))->assertSessionHasNoErrors();
        $article = Article::query()->sole();
        $this->delete(route('admin.articles.destroy', $article))->assertRedirect();
        Storage::disk('public')->assertMissing(substr($article->image, 6));
    }

    public function test_svg_and_oversized_uploads_are_rejected_without_creating_a_post(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->admin()->create());
        foreach ([UploadedFile::fake()->createWithContent('unsafe.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'), UploadedFile::fake()->image('large.jpg')->size(4097), UploadedFile::fake()->image('too-wide.jpg', 6001, 1)] as $image) {
            $this->post(route('admin.articles.store'), $this->postData(['image' => $image]))->assertSessionHasErrors('image');
        }
        $this->assertDatabaseCount('articles', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_invalid_fields_preserve_existing_content(): void
    {
        $article = Article::factory()->create(['slug' => 'an-aerospace-update', 'title' => 'Keep this title']);
        $this->actingAs(User::factory()->admin()->create());
        $this->put(route('admin.articles.update', $article), $this->postData(['title' => '', 'type' => 'invalid', 'status' => 'anything']))->assertSessionHasErrors(['title', 'type', 'status']);
        $this->assertSame('Keep this title', $article->fresh()->title);
        $this->assertDatabaseCount('articles', 1);
    }

    public function test_type_filters_and_search_keep_news_out_of_blog_list(): void
    {
        Article::factory()->create(['title' => 'A specific blog', 'category' => 'engineering']);
        Article::factory()->create(['title' => 'A specific news', 'category' => 'news']);
        Article::factory()->create(['title' => 'A specific announcement', 'category' => 'announcements']);
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.articles.index', ['type' => 'blogs', 'q' => 'specific']))->assertOk()->assertSee('A specific blog')->assertDontSee('A specific news')->assertDontSee('A specific announcement');
        $this->get(route('admin.articles.index', ['type' => 'news']))->assertOk()->assertSee('A specific news')->assertDontSee('A specific blog');
    }

    public function test_media_route_cannot_read_other_files_or_missing_uploads(): void
    {
        $this->get('/media/articles/'.str_repeat('a', 40).'.jpg')->assertNotFound();
        $this->get('/media/private/'.str_repeat('a', 40).'.jpg')->assertNotFound();
        $this->get('/media/articles/config.php')->assertNotFound();
    }

    /** @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function postData(array $overrides = []): array
    {
        return [...['type' => 'blogs', 'title' => 'An aerospace update', 'excerpt' => 'A short community update.', 'content' => "The first paragraph.\n\n## Engineering for tomorrow\n\nA second paragraph.", 'status' => 'draft', 'is_featured' => false], ...$overrides];
    }
}
