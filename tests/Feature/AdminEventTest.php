<?php

namespace Tests\Feature;

use App\Models\SocietyEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdminEventTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_retired_event_management_actions_are_unavailable_even_to_an_administrator(): void
    {
        $event = SocietyEvent::factory()->create();
        $this->actingAs(User::factory()->admin()->create());

        foreach (['/admin/events', '/admin/events/create', '/admin/events/'.$event->slug.'/edit', '/admin/events/'.$event->slug.'/preview'] as $path) {
            $this->get($path)->assertNotFound();
        }
        $this->post('/admin/events', [])->assertNotFound();
        $this->put('/admin/events/'.$event->slug, [])->assertNotFound();
        $this->delete('/admin/events/'.$event->slug)->assertNotFound();
        $this->assertModelExists($event);
    }
}
