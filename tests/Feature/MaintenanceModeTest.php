<?php

namespace Tests\Feature;

use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    public function test_custom_maintenance_page_is_served_until_the_site_is_reopened(): void
    {
        try {
            $this->artisan('down', ['--render' => 'errors::503', '--retry' => 3600])->assertSuccessful();

            foreach (['/', '/news', '/admin/login'] as $path) {
                $this->get($path)->assertServiceUnavailable()
                    ->assertHeader('Retry-After', '3600')
                    ->assertSee('Maintenance in progress')
                    ->assertSee('We’ll be back soon.')
                    ->assertSee('mailto:info@saep.ph', false)
                    ->assertSee('saep-logo.jpg');
            }
        } finally {
            $this->artisan('up')->assertSuccessful();
        }

        $this->get('/admin/login')->assertOk()->assertSee('Sign in to SAEP.');
    }
}
