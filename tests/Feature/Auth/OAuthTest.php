<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_github_redirect_route_should_redirect_to_github(): void
    {
        // This should now redirect to GitHub's authorization page
        $response = $this->get('/api/auth/github/redirect');

        $response->assertStatus(302);
        $this->assertStringContainsString('github.com/login/oauth/authorize', $response->getTargetUrl());
    }
}
