<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloTest extends TestCase
{
    public function test_hello_returns_plain_text(): void
    {
        $this->get('/hello')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertContent('Hello World');
    }

    public function test_controller_renders_the_hello_blade_view(): void
    {
        $this->get('/halo-juga')
            ->assertOk()
            ->assertViewIs('site.halo-juga')
            ->assertViewHas('message', 'Hello World')
            ->assertSee('<h1 lang="en">Hello World</h1>', false);
    }
}
