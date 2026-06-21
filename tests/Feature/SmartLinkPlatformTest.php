<?php

namespace Tests\Feature;

use App\Models\Link;
use App\Models\Page;
use App\Models\Plan;
use App\Models\Theme;
use App\Models\User;
use Database\Seeders\PlanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartLinkPlatformTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(PlanSeeder::class);
    }

    protected function createUserWithPlan(): User
    {
        return User::factory()->create([
            'plan_id' => Plan::where('name', 'Free')->first()->id,
        ]);
    }

    public function test_authenticated_user_can_create_page(): void
    {
        $user = $this->createUserWithPlan();

        $response = $this->actingAs($user)->post(route('dashboard.pages.store'), [
            'slug' => 'naji',
            'title' => 'Naji Store',
            'bio' => 'Welcome to my links',
            'cover_type' => 'color',
            'cover_color' => '#ffffff',
            'background_color' => '#ffffff',
            'button_color' => '#000000',
            'text_color' => '#111111',
            'text_size' => 16,
            'text_style' => 'sans-serif',
            'is_active' => 1,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('pages', [
            'user_id' => $user->id,
            'slug' => 'naji',
            'title' => 'Naji Store',
        ]);

        $this->assertDatabaseHas('themes', [
            'page_id' => Page::first()->id,
            'background_color' => '#ffffff',
        ]);
    }

    public function test_public_page_is_visible_and_records_page_view(): void
    {
        \Illuminate\Support\Facades\Http::fake([
            'api.ipify.org/*' => \Illuminate\Support\Facades\Http::response(['ip' => '185.11.100.1']),
            'ip-api.com/*' => \Illuminate\Support\Facades\Http::response([
                'status' => 'success',
                'country' => 'Palestine',
                'countryCode' => 'PS',
                'city' => 'Ramallah',
            ]),
        ]);

        $page = Page::factory()->create(['slug' => 'demo-page', 'is_active' => true]);
        Theme::factory()->create(['page_id' => $page->id]);
        Link::factory()->create(['page_id' => $page->id, 'title' => 'Instagram', 'url' => 'https://instagram.com']);

        $response = $this->get(route('page.show', 'demo-page'));

        $response->assertOk();
        $response->assertSee('Instagram');

        $this->assertDatabaseHas('analytics_events', [
            'page_id' => $page->id,
            'event_type' => 'page_view',
            'country' => 'فلسطين',
        ]);
    }

    public function test_public_page_records_visitor_country_from_public_ip(): void
    {
        config(['location.testing.enabled' => false]);

        \Illuminate\Support\Facades\Http::fake([
            'ip-api.com/*' => \Illuminate\Support\Facades\Http::response([
                'status' => 'success',
                'country' => 'Jordan',
                'countryCode' => 'JO',
                'city' => 'Amman',
            ]),
        ]);

        $page = Page::factory()->create(['slug' => 'jo-page', 'is_active' => true]);
        Theme::factory()->create(['page_id' => $page->id]);

        $response = $this->withServerVariables(['REMOTE_ADDR' => '5.62.53.1'])
            ->get(route('page.show', 'jo-page'));

        $response->assertOk();

        $this->assertDatabaseHas('analytics_events', [
            'page_id' => $page->id,
            'event_type' => 'page_view',
            'country' => 'الأردن',
            'city' => 'Amman',
        ]);
    }

    public function test_link_redirect_tracks_click_and_redirects(): void
    {
        $page = Page::factory()->create(['is_active' => true]);
        $link = Link::factory()->create([
            'page_id' => $page->id,
            'url' => 'https://example.com',
            'is_active' => true,
        ]);

        $response = $this->get(route('link.redirect', $link));

        $response->assertRedirect('https://example.com');

        $this->assertDatabaseHas('analytics_events', [
            'page_id' => $page->id,
            'link_id' => $link->id,
            'event_type' => 'link_click',
        ]);

        $this->assertSame(1, $link->fresh()->clicks);
    }

    public function test_reserved_slug_is_rejected(): void
    {
        $user = $this->createUserWithPlan();

        $response = $this->actingAs($user)->post(route('dashboard.pages.store'), [
            'slug' => 'dashboard',
            'title' => 'Invalid',
            'cover_type' => 'color',
            'cover_color' => '#ffffff',
        ]);

        $response->assertSessionHasErrors('slug');
    }

    public function test_user_cannot_create_more_than_one_page(): void
    {
        $user = $this->createUserWithPlan();
        Page::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->post(route('dashboard.pages.store'), [
            'slug' => 'second-page',
            'title' => 'Second',
            'cover_type' => 'color',
            'cover_color' => '#ffffff',
        ]);

        $response->assertForbidden();
    }
}
