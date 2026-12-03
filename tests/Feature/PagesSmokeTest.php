<?php

namespace Tests\Feature;

<<<<<<< HEAD
=======
use App\Models\Announcement;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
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

<<<<<<< HEAD
    public function test_dashboards_do_not_show_notification_control(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('data-notif-toggle');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('data-notif-toggle');
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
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

<<<<<<< HEAD
    public function test_announcement_feature_is_removed(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Pengumuman');
        $this->actingAs($user)->get('/announcements')->assertNotFound();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Pengumuman');
        $this->actingAs($admin)->get('/admin/announcements')->assertNotFound();
=======
    public function test_announcements_render(): void
    {
        Announcement::factory()->active()->create();

        $this->actingAs(User::factory()->create())->get(route('announcements.index'))->assertOk();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_admin_categories_render(): void
    {
        Category::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.create'))->assertOk();
    }
}
