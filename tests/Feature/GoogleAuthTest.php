<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogleUser(
        string $id = 'google-123456',
        string $name = 'Tamu Google',
        string $email = 'google@archata.test',
        ?string $avatar = 'https://example.com/avatar.jpg',
    ): SocialiteUser {
        $user = new SocialiteUser;
        $user->map([
            'id' => $id,
            'nickname' => null,
            'name' => $name,
            'email' => $email,
            'avatar' => $avatar,
        ]);

        return $user;
    }

    public function test_login_page_displays_google_buttons_for_login_and_register(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Masuk dengan Google');
        $response->assertSee(route('auth.google'));
        $this->assertSame(2, substr_count($response->getContent(), 'Masuk dengan Google'));
    }

    public function test_redirect_to_google_returns_error_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $response = $this->get('/auth/google');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
    }

    public function test_redirect_to_google_calls_socialite_when_configured(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://127.0.0.1:8000/auth/google/callback',
        ]);

        $provider = Mockery::mock();
        $provider->shouldReceive('redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);

        $response = $this->get('/auth/google');

        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_new_google_user_gets_tamu_role_and_500_bonus_points(): void
    {
        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->once()
            ->andReturn($this->fakeGoogleUser('gid-new', 'Budi Santoso', 'budi@example.com'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('home'));
        $response->assertSessionHas('sukses');

        $this->assertAuthenticated();
        $user = User::where('email', 'budi@example.com')->firstOrFail();

        $this->assertSame('gid-new', $user->google_id);
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame('https://example.com/avatar.jpg', $user->avatar);
        $this->assertSame('tamu', $user->role);
        $this->assertSame(500, $user->poin);
        $this->assertNotEmpty($user->password);

        $this->assertDatabaseHas('point_histories', [
            'user_id' => $user->id,
            'tipe' => 'masuk',
            'poin' => 500,
            'keterangan' => 'Bonus pendaftaran akun baru Archata Reward',
        ]);
    }

    public function test_existing_email_user_is_linked_without_duplicate_account_or_double_points(): void
    {
        $existing = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@archata.test',
            'password' => 'tamu12345',
            'role' => 'tamu',
            'poin' => 250,
        ]);

        $provider = Mockery::mock();
        $provider->shouldReceive('user')
            ->once()
            ->andReturn($this->fakeGoogleUser('gid-siti', 'Siti Google', 'siti@archata.test'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->once()
            ->andReturn($provider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($existing->fresh());
        $this->assertSame(1, User::where('email', 'siti@archata.test')->count());

        $existing->refresh();
        $this->assertSame('gid-siti', $existing->google_id);
        $this->assertSame('https://example.com/avatar.jpg', $existing->avatar);
        $this->assertSame(250, $existing->poin);
        $this->assertDatabaseCount('point_histories', 0);
    }

    public function test_admin_and_resepsionis_redirect_to_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin Archata',
            'email' => 'admin@archata.test',
            'password' => 'admin12345',
            'role' => 'admin',
            'poin' => 0,
            'google_id' => 'gid-admin',
        ]);

        $resepsionis = User::create([
            'name' => 'Resepsionis Archata',
            'email' => 'resepsionis@archata.test',
            'password' => 'resep12345',
            'role' => 'resepsionis',
            'poin' => 0,
        ]);

        $provider1 = Mockery::mock();
        $provider1->shouldReceive('user')
            ->once()
            ->andReturn($this->fakeGoogleUser('gid-admin', 'Admin Archata', 'admin@archata.test'));

        $provider2 = Mockery::mock();
        $provider2->shouldReceive('user')
            ->once()
            ->andReturn($this->fakeGoogleUser('gid-resep', 'Resepsionis Archata', 'resepsionis@archata.test'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->twice()
            ->andReturn($provider1, $provider2);

        $responseAdmin = $this->get('/auth/google/callback');
        $responseAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post('/logout');

        $responseResep = $this->get('/auth/google/callback');
        $responseResep->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($resepsionis->fresh());
    }

    public function test_cancelled_google_login_redirects_to_login_with_error(): void
    {
        $response = $this->get('/auth/google/callback?error=access_denied');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('google');
        $this->assertGuest();
    }

    public function test_invalid_state_and_connection_errors_redirect_to_login_with_error(): void
    {
        $providerInvalid = Mockery::mock();
        $providerInvalid->shouldReceive('user')
            ->once()
            ->andThrow(new InvalidStateException);

        $providerError = Mockery::mock();
        $providerError->shouldReceive('user')
            ->once()
            ->andThrow(new RuntimeException('Connection timeout'));

        Socialite::shouldReceive('driver')
            ->with('google')
            ->twice()
            ->andReturn($providerInvalid, $providerError);

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->get('/auth/google/callback')
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
    }
}