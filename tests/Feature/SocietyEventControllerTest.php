<?php

namespace Tests\Feature;

use App\Models\SocietyEvent;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SocietyEventControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_retired_event_pages_are_unavailable_and_existing_records_are_preserved(): void
    {
        $event = SocietyEvent::factory()->published()->create();

        $this->get('/events')->assertNotFound();
        $this->get('/events/'.$event->slug)->assertNotFound();
        $this->assertModelExists($event);
    }
}
