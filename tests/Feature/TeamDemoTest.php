<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_team_space_links_open_the_guest_demo(): void
    {
        $demoLink = 'href="'.url('/demo').'"';

        $this->get('/')->assertOk()->assertSee($demoLink, false);
        $this->get('/login')->assertOk()->assertSee($demoLink, false);
        $this->get('/demo')->assertRedirect('/demo/index.html');
        $this->assertGuest();
    }
}
