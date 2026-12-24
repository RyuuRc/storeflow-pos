<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_renders_public_landing_page(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('StoreFlow POS');
    }
}
