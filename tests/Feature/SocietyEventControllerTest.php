<?php

namespace Tests\Feature;

use App\Models\SocietyEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SocietyEventControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_upcoming_events_include_ongoing_events_and_exclude_drafts_and_past_events(): void
    {
        $this->freezeTime();
        SocietyEvent::factory()->published()->create(['title' => 'Upcoming technical forum']);
        SocietyEvent::factory()->published()->ongoing()->create(['title' => 'Ongoing learning session']);
        SocietyEvent::factory()->published()->past()->create(['title' => 'Completed society event']);
        SocietyEvent::factory()->create(['title' => 'An unpublished event']);

        $response = $this->get(route('events.index'));

        $response->assertOk()->assertSee('Upcoming technical forum')->assertSee('Ongoing learning session')
            ->assertDontSee('Completed society event')->assertDontSee('An unpublished event');
    }

    public function test_past_events_are_available_separately(): void
    {
        $this->freezeTime();
        SocietyEvent::factory()->published()->past()->create(['title' => 'Completed technical forum']);
        SocietyEvent::factory()->published()->create(['title' => 'Future society forum']);

        $response = $this->get(route('events.index', ['view' => 'past']));

        $response->assertOk()->assertSee('Completed technical forum')->assertDontSee('Future society forum');
    }

    public function test_event_filter_rejects_unknown_periods(): void
    {
        $response = $this->from(route('events.index'))->get(route('events.index', ['view' => 'unknown']));

        $response->assertRedirect(route('events.index'))->assertSessionHasErrors('view');
    }

    public function test_event_page_shows_schedule_and_escapes_description(): void
    {
        $this->freezeTime();
        $event = SocietyEvent::factory()->published()->create([
            'title' => 'Aerospace forum',
            'location' => 'Society conference room',
            'description' => '<script>alert("unsafe")</script>',
            'is_demo' => true,
        ]);

        $response = $this->get(route('events.show', $event));

        $response->assertOk()->assertSee('Aerospace forum')->assertSee('Society conference room')
            ->assertSee('Sample event')->assertSee('PHT')
            ->assertSee('<script>alert("unsafe")</script>')->assertDontSee('<script>alert("unsafe")</script>', false);
    }

    public function test_draft_event_is_not_publicly_accessible(): void
    {
        $event = SocietyEvent::factory()->create();

        $response = $this->get(route('events.show', $event));

        $response->assertNotFound();
    }

    public function test_event_with_future_publication_date_is_not_publicly_accessible(): void
    {
        $this->freezeTime();
        $event = SocietyEvent::factory()->create(['published_at' => now()->addDay()]);

        $response = $this->get(route('events.show', $event));

        $response->assertNotFound();
    }
}
