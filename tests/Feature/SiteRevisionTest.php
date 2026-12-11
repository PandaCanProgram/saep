<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Officer;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SiteRevisionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_public_navigation_includes_membership_and_the_requested_destinations(): void
    {
        $response = $this->get(route('home'))->assertOk();
        preg_match('/<nav id="main-navigation".*?<\/nav>/s', $response->getContent(), $matches);
        $this->assertArrayHasKey(0, $matches);
        preg_match_all('/<a\b[^>]*>(.*?)<\/a>/s', $matches[0], $links);
        $this->assertSame(['Home', 'About Us', 'News', 'Members', 'FAQs', 'Contacts', 'Membership'], array_map(fn (string $label): string => trim(strip_tags($label)), $links[1]));
        preg_match_all('/href="([^"]+)"/', $matches[0], $destinations);
        $this->assertSame([route('home').'#home', route('about'), route('home').'#news', route('members'), route('home').'#faqs', route('home').'#contacts', route('membership')], $destinations[1]);
        foreach (['home', 'about', 'news', 'faqs', 'contacts'] as $section) {
            $response->assertSee('id="'.$section.'" data-home-section', false);
        }
        $response->assertSee('Our mission')->assertSee('Our vision')->assertDontSee('Read the full published mission and vision')->assertSee('More about SAEP')->assertSee('More about our network')->assertSee(route('about').'#network')->assertDontSee('Sample introduction')->assertDontSee('>Blog<', false)->assertDontSee('>Events<', false);
    }

    public function test_public_pages_link_to_the_supplied_social_accounts_with_clear_accessible_labels(): void
    {
        foreach (['home', 'about'] as $page) {
            $response = $this->get(route($page))->assertOk();
            preg_match('/<nav[^>]*aria-label="SAEP social media".*?<\/nav>/s', $response->getContent(), $matches);
            $this->assertArrayHasKey(0, $matches);
            $this->assertSame(3, substr_count($matches[0], 'target="_blank" rel="noopener noreferrer"'));
            $this->assertStringContainsString('href="https://www.facebook.com/theaeroengineer/"', $matches[0]);
            $this->assertStringContainsString('href="https://www.instagram.com/inhinaero/"', $matches[0]);
            $this->assertStringContainsString('href="https://www.linkedin.com/company/society-of-aerospace-engineers-of-the-philippines/"', $matches[0]);
            $this->assertStringContainsString('SAEP LPU-C Student Chapter on Instagram (opens in a new tab)', $matches[0]);
            $this->assertSame(3, substr_count($matches[0], 'alt=""'));
        }
    }

    public function test_about_page_shows_society_artwork_and_officers_without_sample_profile_notice(): void
    {
        Officer::factory()->create(['name' => 'Engr. Sample President', 'role' => 'President']);

        $this->get(route('about'))->assertOk()->assertDontSee('Sample society profile')->assertSee('images/saep-front.jpg')->assertSee('Who we are')
            ->assertSee('Our mission')->assertSee('Our vision')->assertDontSee('Verbatim excerpt')->assertDontSee('https://www.saep.com.ph/mission-vision/')->assertSee('1950')->assertSee('1984')->assertSee('id="officers"', false)
            ->assertSee('Engr. Sample President')->assertSee('President')
            ->assertSee('SAEP-EMEA')->assertSee('Engr. Edgar B. Aguilar II')->assertSee('Engr. Shyre Mejia')
            ->assertSee('mailto:shyredeusebio@gmail.com')->assertSee('tel:+97433418442')
            ->assertSee('Professional contact (2024 brochure)')->assertSee('Founding Governor (2025 publication)')
            ->assertDontSee('CENTRO 2025, pages 26 and 68')->assertDontSee('HAU recognition record')->assertDontSee('Public chapter listing')->assertDontSee('SAEP-SCF organizational profile')->assertDontSee('Current details await SAEP confirmation.');
        $this->get('/officers')->assertMovedPermanently()->assertRedirect(route('about').'#officers');
    }

    public function test_network_shows_available_contacts_without_placeholder_fields_or_pending_notes(): void
    {
        $this->get(route('about'))->assertOk()->assertSee('SAEP-SCF - Student Chapters Federation')
            ->assertSee('Pasay City, Philippines')->assertSee('School-Based Organizations')
            ->assertSee('https://www.instagram.com/thesaepscf/')
            ->assertSee('https://www.linkedin.com/company/society-of-aerospace-engineers-of-the-philippines-%E2%80%93-student-chapters-federation/')
            ->assertSee('mailto:saephauscay2627@gmail.com')->assertDontSee('saephau2021@gmail.com')
            ->assertSee('mailto:saepmmclstudentchapter@gmail.com')->assertSee('tel:+639457785796')
            ->assertSee('0945 778 5796')->assertSee('June 16, 2018')->assertDontSee('Current chapter accreditation')->assertDontSee('To be announced')
            ->assertDontSee('PATTS Aeronautical Engineering Research Organization (AERO)')
            ->assertDontSee('href="https://saepscf.com/"', false);
    }

    public function test_home_network_lists_both_school_chapters_with_short_descriptions(): void
    {
        $response = $this->get(route('home'))->assertOk()->assertSee('SAEP-EMEA')->assertSee('SAEP-SCF - Student Chapters Federation')
            ->assertSee('Holy Angel University - SAEP-HAUSC')->assertSee('SAEP-MMCL')
            ->assertDontSee('School-Based Organizations')->assertSee('A student-representative federation focused on the rights and welfare of aviation students.');

        preg_match('/<section class="home-network-preview".*?<\/section>/s', $response->getContent(), $matches);
        $this->assertArrayHasKey(0, $matches);
        $this->assertSame(4, substr_count($matches[0], 'network-preview-card'));
        $this->assertSame(4, substr_count($matches[0], 'network-preview-description'));
    }

    public function test_home_and_about_show_the_complete_supplied_mission_and_vision(): void
    {
        foreach (['home', 'about'] as $page) {
            $this->get(route($page))->assertOk()
                ->assertSee('The Society of Aerospace Engineers of the Philippines shall develop and advance the Aeronautical Engineering profession towards its recognition in the international aviation industry through:')
                ->assertSee('Harmonious relationship among its members;')
                ->assertSee('Recognition by relevant government agencies and non-governmental organizations.;')
                ->assertSee('Advocacy of international linkages; and')
                ->assertSee('Enhancement and promotion of the global competitiveness of the Filipino aeronautical engineering professionals.')
                ->assertSee('The Society of Aerospace Engineers of the Philippines shall be geared towards the pursuit of recognition in the international aviation community.')
                ->assertSee('It shall accelerate the development of high-leveled Aeronautical Engineers to make them productive members of the society.')
                ->assertDontSee('Excerpt')->assertDontSee('Verbatim excerpt')
                ->assertDontSee('Read the full published mission and vision');
        }
    }

    public function test_homepage_shows_all_poster_questions_and_answers_without_expanding_or_a_more_link(): void
    {
        $response = $this->get(route('home'))->assertOk()->assertDontSee('More FAQs')
            ->assertSee('I JUST TOOK THE RECENT AERO BOARD EXAMINATION LAST 2024, CAN I APPLY FOR THE JUNE 2025 BOARD EXAM IN ABU DHABI, UAE?')
            ->assertSee('PRC INTERVIEW IS NORMALLY AROUND 7 DAYS BEFORE THE EXAMINATION DATE. IT WOULD BE ADVISABLE TO BE IN THE COUNTRY 2-3 DAYS PRIOR TO THIS TO ADJUST IN THE TIME ZONE AND WEATHER.')
            ->assertSee('YES. IT WOULD BE THE SAME LICENSE REGISTERED UNDER THE PHILIPPINES NOT UNDER UAE.')
            ->assertSee('WE WILL ENSURE ALL DOCUMENTS ARE COMPLETE FROM BOTH SIDES INCLUDING OFFICIAL ENDORSEMENTS TO ENSURE SMOOTH EXIT OF THE COUNTRY.')
            ->assertDontSee('according to the June 2025 guide')->assertDontSee('These amounts relate to');

        preg_match('/<section id="faqs".*?<\/section>/s', $response->getContent(), $matches);
        $this->assertArrayHasKey(0, $matches);
        $this->assertSame(10, substr_count($matches[0], '<article class="faq-item"'));
        $this->assertStringNotContainsString('<details', $matches[0]);
        $this->assertStringContainsString('100 AED FOR PPO-UAE MEMBERSHIP.', $matches[0]);
    }

    public function test_full_faq_page_keeps_the_original_travel_details(): void
    {
        $this->get(route('faqs'))->assertOk()->assertSee('OTHER IMPORTANT DETAILS:')
            ->assertSee('PLEASE ADVISE THE ASPIRANT TO PREPARE FOR THE FOLLOWING:')
            ->assertSee('PASSPORT COPY (MUST BE MORE THAN 6 MONTHS VALID)')
            ->assertSee('2X2 PICTURE WHITE BACKGROUND')->assertSee('HOTEL BOOKING')->assertSee('ROUNDTRIP TICKET')
            ->assertSee('IT IS ADVISABLE TO GATHER AT LEAST 10 ASPIRANTS TO AVAIL GROUP BOOKING FARES.')
            ->assertSee('A FORMAL BRIEFING SHALL BE CONDUCTED PRIOR TO DEPARTURE FROM THE PHILIPPINES.');
    }

    public function test_navigation_opens_full_about_page_while_other_options_target_homepage_sections(): void
    {
        $response = $this->get(route('faqs'))->assertOk();
        preg_match('/<nav id="main-navigation".*?<\/nav>/s', $response->getContent(), $matches);
        $this->assertArrayHasKey(0, $matches);
        $this->assertStringContainsString('href="'.route('about').'"', $matches[0]);
        foreach (['home', 'news', 'faqs', 'contacts'] as $section) {
            $this->assertStringContainsString('href="'.route('home').'#'.$section.'"', $matches[0]);
        }
    }

    public function test_admin_dashboard_shows_only_news_and_draft_counts(): void
    {
        Article::factory()->create(['category' => 'engineering', 'title' => 'Archived blog in drafts']);
        Article::factory()->create(['category' => 'announcements', 'title' => 'Archived member announcement']);
        Officer::factory()->create();
        Article::factory()->create(['category' => 'news', 'title' => 'Newsroom draft']);

        $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Newsroom draft')->assertDontSee('Archived blog in drafts')
            ->assertDontSee('Blog posts')->assertDontSee('> Events</a>', false)
            ->assertDontSee('Announcements')->assertDontSee('Archived member announcement')
            ->assertSee(route('admin.officers.index'))
            ->assertViewHas('counts', fn (array $counts): bool => $counts === ['news' => 1, 'drafts' => 1]);
    }

    public function test_retired_content_is_private_and_cannot_be_managed(): void
    {
        $blog = Article::factory()->published()->create(['category' => 'engineering', 'title' => 'Preserved legacy blog']);
        $this->actingAs(User::factory()->admin()->create());
        $announcement = Article::factory()->published()->create(['category' => 'announcements', 'title' => 'Preserved legacy announcement']);
        foreach ([$blog, $announcement] as $article) {
            $this->get(route('admin.articles.edit', $article))->assertNotFound();
            $this->get(route('admin.articles.preview', $article))->assertNotFound();
            $this->put(route('admin.articles.update', $article), ['type' => 'news', 'title' => 'Overwritten', 'excerpt' => 'An introduction', 'content' => 'A body', 'status' => 'draft', 'is_featured' => false])->assertNotFound();
            $this->delete(route('admin.articles.destroy', $article))->assertNotFound();
            $this->get(route('articles.show', $article))->assertNotFound();
            $this->get(route('articles.legacy', $article))->assertNotFound();
            $this->assertNotSame('Overwritten', $article->fresh()->title);
        }
    }

    public function test_retired_content_types_cannot_be_created_or_filtered_in_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        foreach (['blogs', 'announcements'] as $type) {
            $this->post(route('admin.articles.store'), ['type' => $type, 'title' => 'Unsupported content', 'excerpt' => 'Introduction', 'content' => 'Content', 'status' => 'draft', 'is_featured' => false])->assertSessionHasErrors('type');
            $this->getJson(route('admin.articles.create', ['type' => $type]))->assertUnprocessable()->assertJsonValidationErrors('type');
            $this->getJson(route('admin.articles.index', ['type' => $type]))->assertUnprocessable()->assertJsonValidationErrors('type');
        }
        $this->assertDatabaseCount('articles', 0);
    }
}
