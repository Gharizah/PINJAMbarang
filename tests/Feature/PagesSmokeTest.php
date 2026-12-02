<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_renders(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_user_dashboard_renders(): void
    {
        $this->actingAs(User::factory()->create())->get(route('dashboard'))->assertOk();
    }

    public function test_admin_dashboard_renders(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))->assertOk();
    }

    public function test_catalog_pages_render(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create();

        $this->actingAs($user)->get(route('catalog.index'))->assertOk();
        $this->actingAs($user)->get(route('catalog.show', $item))->assertOk();
    }

    public function test_profile_renders(): void
    {
        $this->actingAs(User::factory()->create())->get(route('profile.show'))->assertOk();
    }

    public function test_announcements_render(): void
    {
        Announcement::factory()->active()->create();

        $this->actingAs(User::factory()->create())->get(route('announcements.index'))->assertOk();
    }

    public function test_admin_categories_render(): void
    {
        Category::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();
    }
}
