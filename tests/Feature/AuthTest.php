<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_books(): void
    {
        $this->get('/')->assertRedirect(route('books.index'));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('books.index'))->assertRedirect(route('login'));
        $this->get(route('books.create'))->assertRedirect(route('login'));
    }

    public function test_login_page_is_displayed(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Biblioteca');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura-123']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'senha-segura-123',
        ])->assertRedirect(route('books.index'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura-123']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'senha-errada',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_blocked_after_too_many_failed_attempts(): void
    {
        $user = User::factory()->create(['password' => 'senha-segura-123']);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login'), ['email' => $user->email, 'password' => 'errada']);
        }

        // Mesmo com a senha correta, o login fica bloqueado temporariamente
        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'senha-segura-123',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_authenticated_user_does_not_see_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect();
    }
}
