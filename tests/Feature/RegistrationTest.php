<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_workspace_registration_requires_an_administrator(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['email' => 'guest@example.test'])->assertMethodNotAllowed();
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }
}
