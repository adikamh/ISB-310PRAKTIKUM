<?php

namespace Tests\Feature;

use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class ProjectFeatureTest extends TestCase
{
    public function test_home_page_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_login_page_returns_successful_response(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_google_redirect_route_returns_redirect_response(): void
    {
        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn(new class {
                public function redirect()
                {
                    return redirect('https://accounts.google.com/o/oauth2/auth');
                }
            });

        $response = $this->get('/auth/google/redirect');

        $response->assertStatus(302);
    }
}
