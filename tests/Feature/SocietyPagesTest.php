<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Officer;
use Database\Seeders\OfficerSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SocietyPagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_news_page_shows_only_published_news(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['category' => 'news', 'title' => 'Society news story']);
        Article::factory()->published()->create(['category' => 'announcements', 'title' => 'Important member notice']);
        Article::factory()->published()->create(['category' => 'engineering', 'title' => 'An engineering blog story']);
        Article::factory()->create(['category' => 'news', 'title' => 'A draft news item']);

        $response = $this->get(route('news.index'));

        $response->assertOk()->assertSee('Society news story')->assertSee('Back to home')
            ->assertSee('<a class="text-link back-link" href="'.route('home').'#news">', false)
            ->assertDontSee('Important member notice')
            ->assertDontSee('An engineering blog story')->assertDontSee('A draft news item');
    }

    public function test_retired_announcements_filter_is_rejected(): void
    {
        $this->freezeTime();
        Article::factory()->published()->create(['category' => 'news', 'title' => 'An ordinary news story']);
        Article::factory()->published()->create(['category' => 'announcements', 'title' => 'A society announcement']);

        $response = $this->getJson(route('news.index', ['category' => 'announcements']));

        $response->assertUnprocessable()->assertJsonValidationErrors('category');
    }

    public function test_about_page_identifies_the_provided_officer_term(): void
    {
        $this->seed(OfficerSeeder::class);
        $response = $this->get(route('about'));

        $response->assertOk()->assertSee('2024–2027')->assertDontSee('2024–2025')->assertSee('Dr. Jay Jack R. Manzano')
            ->assertSee('President')->assertDontSee('View original board roster');
    }

    public function test_existing_2024_officers_receive_the_extended_term_without_changing_other_boards(): void
    {
        $officer = Officer::factory()->create(['term_start' => 2024, 'term_end' => 2025, 'name' => 'Existing officer']);
        $otherBoard = Officer::factory()->create(['term_start' => 2022, 'term_end' => 2023]);
        $migration = require database_path('migrations/2026_12_11_035447_extend_2024_officer_term_to_2027.php');

        $migration->up();

        $this->assertSame(2027, $officer->fresh()->term_end);
        $this->assertSame('Existing officer', $officer->fresh()->name);
        $this->assertSame(2023, $otherBoard->fresh()->term_end);
        $this->get(route('about', ['term' => '2024-2027']))->assertOk()->assertSee('Existing officer');

        $migration->down();

        $this->assertSame(2025, $officer->fresh()->term_end);
        $this->assertSame(2023, $otherBoard->fresh()->term_end);
    }

    public function test_membership_page_includes_the_decoded_application_link_and_qr(): void
    {
        $response = $this->get(route('membership'));

        $response->assertOk()->assertSee('https://forms.gle/moLSYG87quh3Gbfo8')
            ->assertSee('saep-membership-qr.svg')->assertSee('Open application form');
    }

    public function test_contact_page_provides_a_form_and_secretariat_details(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk()->assertSee('info@saep.ph')->assertSee('PATTS College of Aeronautics')
            ->assertSee('Send an inquiry.')->assertSee('Send inquiry');
    }
}
