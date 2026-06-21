<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('register.pending', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'approved_at' => null,
        ]);
    }

    public function test_registration_normalizes_mixed_case_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'Test@Example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('register.pending', absolute: false));
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_pending_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'approved_at' => null,
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_registration_pending_page_shows_whatsapp_button(): void
    {
        $response = $this->get(route('register.pending'));

        $response->assertOk();
        $response->assertSee(__('Registration request submitted'));
        $response->assertSee('wa.me/'.config('support.whatsapp'), false);
    }
}
