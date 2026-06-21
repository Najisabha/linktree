<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Plan;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanSeeder::class);
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'user', 'approved_at' => null]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee(__('Users'));
        $response->assertSee(__('Notifications'));
        $response->assertSee(__('Total Users'));
    }

    public function test_regular_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_view_user_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'user',
            'plan_id' => Plan::where('name', 'Free')->first()->id,
        ]);
        Page::factory()->create(['user_id' => $user->id, 'title' => 'Test Store']);

        $response = $this->actingAs($admin)->get(route('admin.users.dashboard', $user));

        $response->assertOk();
        $response->assertSee('Test Store');
    }

    public function test_banned_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'status' => false,
            'password' => 'password',
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_upgrade_subscription(): void
    {
        $freePlan = Plan::where('name', 'Free')->first();
        $premiumPlan = Plan::where('name', 'Premium')->first();

        $user = User::factory()->create(['plan_id' => $freePlan->id]);

        $response = $this->actingAs($user)->post(route('dashboard.subscription.upgrade'), [
            'plan_id' => $premiumPlan->id,
        ]);

        $response->assertRedirect(route('dashboard.subscription'));
        $this->assertSame($premiumPlan->id, $user->fresh()->plan_id);
        $this->assertDatabaseHas('subscriptions', [
            'user_id' => $user->id,
            'plan_id' => $premiumPlan->id,
        ]);
        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'amount' => $premiumPlan->price,
        ]);
    }

    public function test_registration_assigns_free_plan(): void
    {
        $response = $this->post('/register', [
            'name' => 'New User',
            'email' => 'new@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('register.pending', absolute: false));

        $user = User::where('email', 'new@example.com')->first();
        $this->assertNotNull($user->plan_id);
        $this->assertNull($user->approved_at);
        $this->assertDatabaseHas('subscriptions', ['user_id' => $user->id]);
    }

    public function test_admin_can_approve_pending_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create([
            'role' => 'user',
            'approved_at' => null,
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.users.approve', $user));

        $response->assertRedirect();
        $this->assertNotNull($user->fresh()->approved_at);
    }
}
