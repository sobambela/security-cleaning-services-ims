<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationAndSitesTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_user_can_sign_in_and_view_active_sites(): void
    {
        $user = User::factory()->create([
            'username' => 'site.manager',
            'password' => 'secret-password',
            'user_type' => 5,
        ]);
        Site::query()->create(['name' => 'Zulu Site', 'status' => true]);
        Site::query()->create(['name' => 'Archived Site', 'status' => false]);

        $this->postJson('/login', [
            'username' => 'site.manager',
            'password' => 'secret-password',
        ])->assertOk()
            ->assertJsonPath('redirect', route('sites.index'));

        $this->get('/sites')->assertOk()
            ->assertSee('Zulu Site')
            ->assertDontSee('Archived Site');
    }

    public function test_inactive_accounts_cannot_sign_in(): void
    {
        User::factory()->inactive()->create([
            'username' => 'inactive.user',
            'password' => 'secret-password',
        ]);

        $this->postJson('/login', [
            'username' => 'inactive.user',
            'password' => 'secret-password',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('username');

        $this->assertGuest();
    }

    public function test_users_without_site_access_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create(['user_type' => 6]))
            ->get('/sites')
            ->assertForbidden();
    }

    public function test_sign_out_ends_the_authenticated_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
