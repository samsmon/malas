<?php

namespace Tests\Feature;

use Tests\TestCase;

class SsoStateTest extends TestCase
{
    public function test_callback_without_a_started_login_is_rejected(): void
    {
        $this->get('/auth/callback?code=abc')->assertForbidden();
    }
}
