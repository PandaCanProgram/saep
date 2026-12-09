<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ArticleControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_homepage_shows_published_stories_and_featured_article(): void
    {
        $this->freezeTime();
        $featured = Article::factory()->published()->featured()->create(['title' => 'Our shared aerospace future']);
        $story = Article::factory()->published()->create(['title' => 'A better propulsion question']);
        Article::factory()->create(['title' => 'Confidential draft']);
        Article::factory()->scheduled()->create(['title' => 'Future announcement']);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Society of Aerospace Engineers')
            ->assertSee($featured->title)
            ->assertSee($story->title)
            ->assertDontSee('Confidential draft')
            ->assertDontSee('Future announcement')
            ->assertViewHas('featured', fn (Article $article): bool => $article->is($featured));
    }

    public function test_category_filter_limits_story_results(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['category' => 'research', 'excerpt' => 'A unique research perspective.']);
        Article::factory()->published()->create(['category' => 'engineering', 'excerpt' => 'A different engineering perspective.']);

        $response = $this->get(route('home', ['category' => 'research']));

        $response->assertOk()->assertSee('A unique research perspective.')
            ->assertDontSee('A different engineering perspective.')
            ->assertViewHas('featured', null);
    }

    public function test_search_and_category_filters_work_together(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['title' => 'Orbital research', 'category' => 'research', 'excerpt' => 'The matching research story.']);
        Article::factory()->published()->create(['title' => 'Orbital engineering', 'category' => 'engineering', 'excerpt' => 'A story from another category.']);
        Article::factory()->published()->create(['title' => 'Learning to read', 'category' => 'research', 'excerpt' => 'A story without the search phrase.']);

        $response = $this->get(route('home', ['q' => 'Orbital', 'category' => 'research']));

        $response->assertOk()->assertSee('The matching research story.')
            ->assertDontSee('A story from another category.')
            ->assertDontSee('A story without the search phrase.');
    }

    public function test_search_finds_authors_and_excerpts(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['author_name' => 'Orbital Research Team', 'excerpt' => 'Found through the author.']);
        Article::factory()->published()->create(['excerpt' => 'An orbital perspective in the excerpt.']);

        $response = $this->get(route('home', ['q' => 'orbital']));

        $response->assertOk()->assertSee('Found through the author.')
            ->assertSee('An orbital perspective in the excerpt.');
    }

    public function test_search_treats_sql_syntax_as_a_search_phrase(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['excerpt' => 'This should not match an injection phrase.']);

        $response = $this->get(route('home', ['q' => "' OR 1=1 --"]));

        $response->assertOk()->assertSee('No stories found.')
            ->assertDontSee('This should not match an injection phrase.');
    }

    public function test_invalid_category_and_non_string_search_are_rejected(): void
    {
        $response = $this->from(route('home'))->get(route('home', [
            'category' => 'not-a-topic',
            'q' => ['unexpected'],
        ]));

        $response->assertRedirect(route('home'))->assertSessionHasErrors([
            'category' => 'Choose one of the journal topics.',
            'q' => 'Enter a search phrase.',
        ]);
    }

    public function test_search_has_a_length_limit(): void
    {
        $response = $this->from(route('home'))->get(route('home', ['q' => str_repeat('a', 121)]));

        $response->assertRedirect(route('home'))->assertSessionHasErrors([
            'q' => 'Keep your search to 120 characters or fewer.',
        ]);
    }

    public function test_story_pagination_preserves_search_filters(): void
    {
        $this->freezeTime();
        Article::factory()->published()->count(7)->create(['title' => 'Orbital perspectives', 'category' => 'research']);

        $response = $this->get(route('home', ['q' => 'Orbital', 'category' => 'research']));

        $response->assertOk()->assertSee('Page 1 of 2')
            ->assertSee('category=research')->assertSee('q=Orbital');
    }

    public function test_published_story_can_be_read_by_its_slug(): void
    {
        $this->freezeTime();
        $story = Article::factory()->published()->create([
            'content' => "A useful opening paragraph.\n\n## The engineering question\n\nA thoughtful conclusion.",
        ]);

        $response = $this->get(route('articles.show', $story));

        $response->assertOk()->assertSee($story->title)
            ->assertSee('A useful opening paragraph.')
            ->assertSee('<h2>The engineering question</h2>', false)
            ->assertSee('A thoughtful conclusion.');
    }

    public function test_draft_story_is_not_publicly_accessible(): void
    {
        $story = Article::factory()->create();

        $response = $this->get(route('articles.show', $story));

        $response->assertNotFound();
    }

    public function test_scheduled_story_is_not_publicly_accessible(): void
    {
        $this->freezeTime();
        $story = Article::factory()->scheduled()->create();

        $response = $this->get(route('articles.show', $story));

        $response->assertNotFound();
    }

    public function test_story_escapes_editorial_fields_and_body(): void
    {
        $this->freezeTime();
        $unsafe = '<script>alert("unsafe")</script>';
        $story = Article::factory()->published()->create([
            'title' => $unsafe,
            'excerpt' => $unsafe,
            'author_name' => $unsafe,
            'content' => $unsafe,
        ]);

        $response = $this->get(route('articles.show', $story));

        $response->assertOk()->assertSee($unsafe)->assertDontSee($unsafe, false);
    }

    public function test_related_stories_exclude_unpublished_content(): void
    {
        $this->freezeTime();
        $story = Article::factory()->published()->create(['category' => 'research']);
        $related = Article::factory()->published()->create(['category' => 'research', 'title' => 'A related perspective']);
        Article::factory()->create(['category' => 'research', 'title' => 'An unfinished research draft']);
        Article::factory()->published()->create(['category' => 'careers', 'title' => 'An unrelated careers story']);

        $response = $this->get(route('articles.show', $story));

        $response->assertOk()->assertSee($related->title)
            ->assertDontSee('An unfinished research draft')
            ->assertDontSee('An unrelated careers story');
    }

    public function test_empty_journal_shows_an_intentional_empty_state(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()->assertSee('The next story starts here.');
    }

    public function test_about_page_is_available(): void
    {
        $response = $this->get(route('about'));

        $response->assertOk()->assertSee('Society of Aerospace Engineers of the Philippines')
            ->assertSee('A shared passion.');
    }
}
