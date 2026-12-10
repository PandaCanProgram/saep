<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_shows_published_updates_and_links_to_the_full_society_profile(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['title' => 'Latest society news', 'category' => 'news']);
        Article::factory()->published()->create(['title' => 'Latest member notice', 'category' => 'announcements']);
        Article::factory()->published()->featured()->create(['title' => 'An archived blog', 'category' => 'research']);
        Article::factory()->create(['title' => 'Confidential draft', 'category' => 'news']);
        Article::factory()->scheduled()->create(['title' => 'Future announcement', 'category' => 'announcements']);

        $this->get(route('home'))->assertOk()->assertSee('Latest society news')->assertDontSee('Latest member notice')
            ->assertSee('More about SAEP')->assertSee(route('about'))->assertSee('Frequently asked')
            ->assertDontSee('An archived blog')->assertDontSee('Confidential draft')->assertDontSee('Future announcement');
    }

    public function test_published_news_can_be_read_at_its_news_address(): void
    {
        $this->freezeTime();
        $article = Article::factory()->published()->create(['category' => 'news', 'content' => "An opening paragraph.\n\n## The next step\n\nA conclusion."]);

        $this->get('/news/'.$article->slug)->assertOk()->assertSee($article->title)->assertSee('An opening paragraph.')
            ->assertSee('<h2>The next step</h2>', false)->assertSee('A conclusion.')->assertSee('Back to news');
    }

    public function test_old_news_links_redirect_to_the_news_address(): void
    {
        $article = Article::factory()->published()->create(['category' => 'news']);

        $this->get('/stories/'.$article->slug)->assertMovedPermanently()->assertRedirect(route('articles.show', $article));
    }

    public function test_old_blog_posts_are_no_longer_publicly_accessible(): void
    {
        $article = Article::factory()->published()->create(['category' => 'engineering']);

        $this->get('/stories/'.$article->slug)->assertNotFound();
        $this->get('/news/'.$article->slug)->assertNotFound();
        $this->assertModelExists($article);
    }

    public function test_draft_and_scheduled_news_are_private_at_both_old_and_new_addresses(): void
    {
        $this->freezeTime();
        $draft = Article::factory()->create(['category' => 'news']);
        $scheduled = Article::factory()->scheduled()->create(['category' => 'news']);
        foreach ([$draft, $scheduled] as $article) {
            $this->get('/news/'.$article->slug)->assertNotFound();
            $this->get('/stories/'.$article->slug)->assertNotFound();
        }
    }

    public function test_news_escapes_editorial_fields_and_body(): void
    {
        $unsafe = '<script>alert("unsafe")</script>';
        $article = Article::factory()->published()->create(['category' => 'news', 'title' => $unsafe, 'excerpt' => $unsafe, 'author_name' => $unsafe, 'content' => $unsafe]);

        $this->get(route('articles.show', $article))->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    public function test_related_updates_exclude_drafts_and_archived_blogs(): void
    {
        $article = Article::factory()->published()->create(['category' => 'news']);
        Article::factory()->published()->create(['category' => 'news', 'title' => 'A related society notice']);
        Article::factory()->published()->create(['category' => 'announcements', 'title' => 'A retired announcement']);
        Article::factory()->create(['category' => 'news', 'title' => 'A private news draft']);
        Article::factory()->published()->create(['category' => 'research', 'title' => 'An archived research blog']);

        $this->get(route('articles.show', $article))->assertOk()->assertSee('A related society notice')
            ->assertDontSee('A private news draft')->assertDontSee('An archived research blog')->assertDontSee('A retired announcement');
    }

    public function test_homepage_has_an_empty_news_state_when_only_archived_blogs_exist(): void
    {
        Article::factory()->published()->create(['category' => 'engineering', 'title' => 'A legacy article']);

        $this->get(route('home'))->assertOk()->assertSee('Society news will appear here.')
            ->assertDontSee('A legacy article');
    }
}
