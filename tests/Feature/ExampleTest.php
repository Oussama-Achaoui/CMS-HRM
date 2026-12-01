<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_public_homepage_renders_after_migration(): void
    {
        $this->get('/')->assertOk()->assertSee('Votre site et vos équipes');
    }
}
