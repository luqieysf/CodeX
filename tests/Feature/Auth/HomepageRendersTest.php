<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageRendersTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders_auth_forms(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('NEURAL IMPRINT AUTHENTICATION', false);
        $response->assertSee('AUTHENTICATE IMPRINT', false);
        $response->assertSee('REGISTER NEURAL IMPRINT', false);
    }
}
