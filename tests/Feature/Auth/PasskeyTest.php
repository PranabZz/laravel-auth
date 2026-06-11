<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PasskeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_registration_options()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->postJson('/api/passkey/register/options');

        $response->assertStatus(200);
        $response->assertJsonStructure(['key', 'options']);
    }

    public function test_can_get_login_options()
    {
        $response = $this->postJson('/api/passkey/login/options');

        $response->assertStatus(200);
        $response->assertJsonStructure(['key', 'options']);
    }
}
