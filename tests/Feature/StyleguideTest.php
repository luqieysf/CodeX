<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StyleguideTest extends TestCase
{
    use RefreshDatabase;

    public function test_styleguide_renders(): void
    {
        $response = $this->get('/styleguide');

        $response->assertOk();
        $response->assertSee('CODEX', false);
        $response->assertSee('cx-panel', false);
    }
}
