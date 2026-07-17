<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageNoCacheTest extends TestCase
{
    public function test_login_page_disables_browser_caching(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertSame('no-cache', $response->headers->get('Pragma'));
    }
}
