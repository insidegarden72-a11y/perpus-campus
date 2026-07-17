<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthProtectionTest extends TestCase
{
    public function test_guest_user_is_redirected_to_login_when_visiting_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/login');
    }
}
