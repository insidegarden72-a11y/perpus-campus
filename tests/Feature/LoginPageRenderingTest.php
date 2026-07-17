<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageRenderingTest extends TestCase
{
    public function test_login_page_renders_without_register_route_error(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Login');
        $response->assertSee('Email');
        $response->assertSee('Password');
    }
}
