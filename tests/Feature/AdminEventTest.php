<?php

namespace Tests\Feature;

use App\Models\SocietyEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminEventTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_can_create_edit_publish_preview_and_delete_an_event(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('admin.events.create'))->assertOk();
        $this->post(route('admin.events.store'), $this->eventData())->assertSessionHasNoErrors()->assertRedirect();
        $event = SocietyEvent::query()->sole();
        $this->assertSame('2027-05-10 01:00', $event->starts_at->format('Y-m-d H:i'));
        $this->assertSame('2027-05-10 04:00', $event->ends_at->format('Y-m-d H:i'));
        $this->get(route('events.show', $event))->assertNotFound();
        $this->get(route('admin.events.preview', $event))->assertOk()->assertSee('Administrator preview');
        $this->get(route('admin.events.edit', $event))->assertOk()->assertSee('2027-05-10T09:00');
        $this->put(route('admin.events.update', $event), $this->eventData(['title' => 'Updated aviation forum', 'status' => 'published']))->assertSessionHasNoErrors();
        $event->refresh();
        $this->get(route('events.show', $event))->assertOk()->assertSee('Updated aviation forum')->assertSee('9:00 AM');
        $this->get(route('admin.events.index', ['q' => 'Updated']))->assertOk()->assertSee('Updated aviation forum');
        $this->delete(route('admin.events.destroy', $event))->assertRedirect(route('admin.events.index'));
        $this->assertModelMissing($event);
        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_event_requires_valid_dates_and_a_unique_address(): void
    {
        SocietyEvent::factory()->create(['slug' => 'aviation-forum']);
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.events.store'), $this->eventData(['ends_at' => '2027-05-10T08:00']))->assertSessionHasErrors(['ends_at', 'slug']);
        $this->post(route('admin.events.store'), $this->eventData(['slug' => 'new-event', 'starts_at' => 'not-a-date', 'location' => '']))->assertSessionHasErrors(['starts_at', 'location']);
        $this->assertDatabaseCount('society_events', 1);
    }

    public function test_scheduled_event_is_hidden_until_its_publication_time(): void
    {
        $this->travelTo(now()->setDate(2026, 12, 7)->startOfDay());
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.events.store'), $this->eventData(['status' => 'published', 'published_at' => '2027-01-01T09:00']))->assertSessionHasNoErrors();
        $event = SocietyEvent::query()->sole();
        $this->get(route('events.index'))->assertDontSee($event->title);
        $this->get(route('events.show', $event))->assertNotFound();
        $this->travelTo($event->published_at->copy()->addMinute());
        $this->get(route('events.index'))->assertOk()->assertSee($event->title);
    }

    public function test_event_can_have_no_end_time_and_be_returned_to_draft(): void
    {
        $this->actingAs(User::factory()->admin()->create())->post(route('admin.events.store'), $this->eventData(['ends_at' => '', 'status' => 'published']))->assertSessionHasNoErrors();
        $event = SocietyEvent::query()->sole();
        $this->assertNull($event->ends_at);
        $this->put(route('admin.events.update', $event), $this->eventData(['ends_at' => '']))->assertSessionHasNoErrors();
        $this->assertNull($event->fresh()->published_at);
        $this->get(route('events.show', $event))->assertNotFound();
    }

    /** @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function eventData(array $overrides = []): array
    {
        return [...['title' => 'Aviation forum', 'slug' => '', 'summary' => 'A forum for aerospace engineers.', 'description' => 'Meet the engineering community.', 'format' => 'Forum', 'location' => 'Manila', 'starts_at' => '2027-05-10T09:00', 'ends_at' => '2027-05-10T12:00', 'status' => 'draft', 'published_at' => ''], ...$overrides];
    }
}
