<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalTest extends TestCase
{
    public function test_company_portal_pages_return_successful_responses(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Bloomrix Company Portal');
        $this->get('/about')->assertStatus(200)->assertSee('About Us');
        $this->get('/services')->assertStatus(200)->assertSee('Our Services');
        $this->get('/contact')->assertStatus(200)->assertSee('Contact Us');
    }

    public function test_welcome_artisan_command_succeeds(): void
    {
        $this->artisan('app:welcome', ['name' => 'Developer'])
            ->expectsOutputToContain('Welcome, Developer, to Bloomrix Company Portal!')
            ->assertExitCode(0);
    }
}
