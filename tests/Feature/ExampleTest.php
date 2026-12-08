<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_pos(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('pos.index'));
    }
}
