<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class NewsDisplayOrderTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_set_display_order_when_creating_and_editing_news(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.articles.create'))->assertOk()->assertSee('Display order')->assertSee('name="sort_order"', false);

        $this->post(route('admin.articles.store'), $this->postData(['sort_order' => 8]))->assertSessionHasNoErrors()->assertRedirect();
        $article = Article::query()->where('title', 'Ordered news')->sole();
        $this->assertSame(8, $article->sort_order);
        $this->get(route('admin.articles.edit', $article))->assertOk()->assertSee('Display order')->assertSee('value="8"', false);

        $this->put(route('admin.articles.update', $article), $this->postData(['sort_order' => 1]))->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame(1, $article->fresh()->sort_order);
        $this->get(route('admin.articles.index'))->assertOk()->assertSee('Display order')->assertDontSee('<th scope="col">No.</th>', false);
    }

    public function test_home_news_and_related_updates_use_manual_order_before_publication_dates(): void
    {
        $this->freezeTime();
        $first = Article::factory()->published()->create(['category' => 'news', 'title' => 'Priority first', 'sort_order' => 0, 'published_at' => now()->subMonth()]);
        $second = Article::factory()->published()->create(['category' => 'news', 'title' => 'Priority second', 'sort_order' => 1, 'published_at' => now()->subWeek()]);
        $third = Article::factory()->published()->create(['category' => 'news', 'title' => 'Priority third', 'sort_order' => 2]);
        $fourth = Article::factory()->published()->create(['category' => 'news', 'title' => 'Priority fourth', 'sort_order' => 3, 'published_at' => now()]);
        Article::factory()->create(['category' => 'news', 'title' => 'Ordered private draft', 'sort_order' => 0]);
        Article::factory()->scheduled()->create(['category' => 'news', 'title' => 'Ordered future news', 'sort_order' => 0]);
        Article::factory()->published()->create(['category' => 'engineering', 'title' => 'Ordered archived blog', 'sort_order' => 0]);

        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Priority first', 'Priority second', 'Priority third'])->assertDontSee('Priority fourth')
            ->assertDontSee('Ordered private draft')->assertDontSee('Ordered future news')->assertDontSee('Ordered archived blog');
        $this->get(route('news.index'))->assertOk()->assertSeeInOrder(['Priority first', 'Priority second', 'Priority third', 'Priority fourth']);
        $this->get(route('articles.show', $fourth))->assertOk()->assertViewHas('relatedArticles', fn ($articles): bool => $articles->modelKeys() === [$first->id, $second->id, $third->id]);
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.articles.index'))->assertOk()->assertSeeInOrder(['Priority first', 'Priority second', 'Priority third', 'Priority fourth']);

        $this->put(route('admin.articles.update', $first), $this->postData(['title' => 'Priority first', 'sort_order' => 9]))->assertSessionHasNoErrors();
        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Priority second', 'Priority third', 'Priority fourth'])->assertDontSee('Priority first');
    }

    public function test_news_pagination_keeps_the_requested_order_across_pages(): void
    {
        $this->freezeTime();
        for ($order = 9; $order >= 0; $order--) {
            Article::factory()->published()->create(['category' => 'news', 'title' => 'Sequence '.$order, 'sort_order' => $order]);
        }

        $this->get(route('news.index'))->assertOk()->assertSeeInOrder(['Sequence 0', 'Sequence 1', 'Sequence 8'])->assertDontSee('Sequence 9');
        $this->get(route('news.index', ['page' => 2]))->assertOk()->assertSee('Sequence 9')->assertDontSee('Sequence 0');
    }

    public function test_equal_display_orders_use_newest_publication_then_id_consistently(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['category' => 'news', 'title' => 'Older publication', 'sort_order' => 0, 'published_at' => now()->subWeek()]);
        Article::factory()->published()->create(['category' => 'news', 'title' => 'Same date lower ID', 'sort_order' => 0]);
        Article::factory()->published()->create(['category' => 'news', 'title' => 'Same date higher ID', 'sort_order' => 0]);

        foreach (['home', 'news.index'] as $page) {
            $this->get(route($page))->assertOk()->assertSeeInOrder(['Same date higher ID', 'Same date lower ID', 'Older publication']);
        }
    }

    public function test_omitting_display_order_preserves_an_existing_value_and_appends_new_posts(): void
    {
        $article = Article::factory()->create(['category' => 'news', 'sort_order' => 7]);
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.articles.update', $article), $this->postData())->assertSessionHasNoErrors();
        $this->assertSame(7, $article->fresh()->sort_order);
        $this->post(route('admin.articles.store'), $this->postData(['title' => 'Default order']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('articles', ['title' => 'Default order', 'sort_order' => 8]);
    }

    public function test_changing_to_an_occupied_position_swaps_the_two_posts_in_both_directions(): void
    {
        $this->freezeTime();
        $first = Article::factory()->published()->create(['category' => 'news', 'title' => 'Original First', 'sort_order' => 0]);
        $middle = Article::factory()->published()->create(['category' => 'news', 'title' => 'Original Middle', 'sort_order' => 1]);
        $last = Article::factory()->published()->create(['category' => 'news', 'title' => 'Original Last', 'sort_order' => 2]);
        $archived = Article::factory()->published()->create(['category' => 'engineering', 'sort_order' => 0]);
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.articles.update', $last), $this->postData(['title' => 'Original Last', 'sort_order' => 0]))->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(0, $last->fresh()->sort_order);
        $this->assertSame(2, $first->fresh()->sort_order);
        $this->assertSame(1, $middle->fresh()->sort_order);
        $this->assertSame(0, $archived->fresh()->sort_order);
        $this->get(route('home'))->assertOk()->assertSeeInOrder(['Original Last', 'Original Middle', 'Original First']);
        $this->get(route('news.index'))->assertOk()->assertSeeInOrder(['Original Last', 'Original Middle', 'Original First']);

        $this->put(route('admin.articles.update', $last), $this->postData(['title' => 'Original Last', 'sort_order' => 2]))->assertSessionHasNoErrors();
        $this->assertSame(0, $first->fresh()->sort_order);
        $this->assertSame(2, $last->fresh()->sort_order);
        $this->assertSame(1, $middle->fresh()->sort_order);
        $this->get(route('news.index'))->assertOk()->assertSeeInOrder(['Original First', 'Original Middle', 'Original Last']);
    }

    public function test_new_posts_append_by_default_and_can_take_an_occupied_position(): void
    {
        $first = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 0]);
        Article::factory()->published()->create(['category' => 'news', 'sort_order' => 1]);
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.articles.create'))->assertOk()->assertSee('value="2"', false);

        $this->post(route('admin.articles.store'), $this->postData(['title' => 'Appended Post']))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('articles', ['title' => 'Appended Post', 'sort_order' => 2]);
        $this->post(route('admin.articles.store'), $this->postData(['title' => 'New First', 'sort_order' => 0]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('articles', ['title' => 'New First', 'sort_order' => 0]);
        $this->assertSame(3, $first->fresh()->sort_order);
        $this->assertSame([0, 1, 2, 3], Article::query()->where('category', 'news')->orderBy('sort_order')->pluck('sort_order')->all());
    }

    public function test_saving_the_same_position_keeps_other_posts_in_place_and_drafts_private(): void
    {
        $draft = Article::factory()->create(['category' => 'news', 'title' => 'Private Draft', 'sort_order' => 0]);
        $published = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 1]);
        $this->actingAs(User::factory()->admin()->create());

        $this->put(route('admin.articles.update', $published), $this->postData(['title' => 'Public Post', 'sort_order' => 1]))->assertSessionHasNoErrors();
        $this->assertSame(0, $draft->fresh()->sort_order);
        $this->assertSame(1, $published->fresh()->sort_order);
        $this->put(route('admin.articles.update', $published), $this->postData(['title' => 'Public Post', 'sort_order' => 0]))->assertSessionHasNoErrors();

        $this->assertSame(1, $draft->fresh()->sort_order);
        $this->assertNull($draft->fresh()->published_at);
        $this->get(route('news.index'))->assertOk()->assertSee('Public Post')->assertDontSee('Private Draft');
    }

    public function test_existing_duplicate_numbers_are_normalized_without_changing_their_display_sequence(): void
    {
        $this->freezeTime();
        $older = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 0, 'published_at' => now()->subWeek()]);
        $newer = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 0]);
        $last = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 7]);
        $archived = Article::factory()->create(['category' => 'engineering', 'sort_order' => 0]);
        $migration = require database_path('migrations/2026_12_16_044245_normalize_news_display_orders.php');

        $migration->up();

        $this->assertSame(0, $newer->fresh()->sort_order);
        $this->assertSame(1, $older->fresh()->sort_order);
        $this->assertSame(2, $last->fresh()->sort_order);
        $this->assertSame(0, $archived->fresh()->sort_order);
    }

    public function test_already_distinct_existing_numbers_are_preserved_by_normalization(): void
    {
        $first = Article::factory()->create(['category' => 'news', 'sort_order' => 4]);
        $second = Article::factory()->create(['category' => 'news', 'sort_order' => 9]);
        $migration = require database_path('migrations/2026_12_16_044245_normalize_news_display_orders.php');

        $migration->up();

        $this->assertSame(4, $first->fresh()->sort_order);
        $this->assertSame(9, $second->fresh()->sort_order);
    }

    public function test_a_failed_save_rolls_back_both_positions_and_removes_the_new_upload(): void
    {
        Storage::fake('public');
        $first = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 0]);
        $second = Article::factory()->published()->create(['category' => 'news', 'sort_order' => 1]);
        $this->actingAs(User::factory()->admin()->create());
        Event::listen('eloquent.saving: '.Article::class, function (Article $article) use ($second): void {
            if ($article->is($second)) {
                throw new RuntimeException('Simulated save failure.');
            }
        });

        try {
            $this->put(route('admin.articles.update', $second), $this->postData(['sort_order' => 0, 'image' => UploadedFile::fake()->image('new-cover.jpg')]))->assertServerError();
        } finally {
            Event::forget('eloquent.saving: '.Article::class);
        }

        $this->assertSame(0, $first->fresh()->sort_order);
        $this->assertSame(1, $second->fresh()->sort_order);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_new_posts_reuse_a_free_number_when_the_highest_number_is_already_used(): void
    {
        Article::factory()->create(['category' => 'news', 'sort_order' => 999]);
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.articles.store'), $this->postData())->assertSessionHasNoErrors();

        $this->assertDatabaseHas('articles', ['title' => 'Ordered news', 'sort_order' => 0]);
    }

    /** @return array<string, array{mixed}> */
    public static function invalidOrders(): array
    {
        return ['negative' => [-1], 'fractional' => [1.5], 'too large' => [1000], 'text' => ['first'], 'array' => [[1]], 'blank' => [''], 'null' => [null]];
    }

    #[DataProvider('invalidOrders')]
    public function test_invalid_display_order_does_not_create_or_change_news(mixed $order): void
    {
        $article = Article::factory()->create(['category' => 'news', 'sort_order' => 4]);
        $this->actingAs(User::factory()->admin()->create());

        $this->post(route('admin.articles.store'), $this->postData(['sort_order' => $order]))->assertSessionHasErrors('sort_order');
        $this->put(route('admin.articles.update', $article), $this->postData(['sort_order' => $order]))->assertSessionHasErrors('sort_order');

        $this->assertSame(4, $article->fresh()->sort_order);
        $this->assertDatabaseCount('articles', 1);
    }

    /** @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function postData(array $overrides = []): array
    {
        return array_replace(['type' => 'news', 'title' => 'Ordered news', 'excerpt' => 'News introduction.', 'content' => 'News details.', 'status' => 'published', 'is_featured' => false], $overrides);
    }
}
