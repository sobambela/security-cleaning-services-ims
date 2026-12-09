<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_vue_application_shell_is_rendered(): void
    {
        $this->withoutVite();

        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('app')
            ->assertSee('id="app"', false);
    }
}
