<?php

namespace Tests\Feature;

use Tests\TestCase;

class SommeTest extends TestCase
{
    public function test_calculate_sum(): void
    {
        $response = $this->get('/somme/4/1');

        $response->assertStatus(200);

        $response->assertSee('4');
        $response->assertSee('1');
        $response->assertSee('5');
    }
}