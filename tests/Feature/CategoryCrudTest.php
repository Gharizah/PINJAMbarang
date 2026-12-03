<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

<<<<<<< HEAD
    public function test_admin_can_list_all_categories_for_datatables(): void
=======
    public function test_admin_can_list_categories_with_pagination(): void
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    {
        $admin = $this->admin();
        Category::factory()->count(20)->create();

        $response = $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();

<<<<<<< HEAD
        $this->assertSame(20, $response->viewData('categories')->count());
        $response->assertSee('data-datatable', false);
=======
        $this->assertSame(15, $response->viewData('categories')->count());
        $this->assertSame(2, $response->viewData('categories')->lastPage());
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_admin_can_search_categories(): void
    {
        $admin = $this->admin();
        Category::factory()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        Category::factory()->create(['name' => 'Furniture', 'slug' => 'furniture']);

        $this->actingAs($admin)->get(route('admin.categories.index', ['search' => 'Elektronik']))
            ->assertOk()->assertSee('Elektronik')->assertDontSee('Furniture');

        // cari via slug
        $this->actingAs($admin)->get(route('admin.categories.index', ['search' => 'furniture']))
            ->assertOk()->assertSee('Furniture')->assertDontSee('Elektronik');
    }

    public function test_admin_can_create_category_with_auto_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Barang Kecil',
            'description' => 'Kategori uji',
        ])->assertRedirect(route('admin.categories.index'))->assertSessionHas('status');

        $this->assertDatabaseHas('categories', [
            'name' => 'Barang Kecil',
            'slug' => 'barang-kecil',
            'description' => 'Kategori uji',
        ]);
    }

    public function test_admin_can_create_category_with_custom_unique_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Alat Tulis',
            'slug' => 'alat-tulis',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Alat Tulis', 'slug' => 'alat-tulis']);
    }

    public function test_create_requires_name(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => '', 'slug' => 'x'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_name_must_be_unique(): void
    {
        $admin = $this->admin();
        Category::factory()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Elektronik'])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_slug_must_be_unique(): void
    {
        $admin = $this->admin();
        Category::factory()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Lainnya', 'slug' => 'elektronik'])
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_slug_must_be_valid(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'X', 'slug' => 'Slug Tidak Valid!'])
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_can_update_category(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create(['name' => 'Lama', 'slug' => 'lama']);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Baru',
            'slug' => 'baru',
            'description' => 'diperbarui',
        ])->assertRedirect(route('admin.categories.index'))->assertSessionHas('status');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Baru', 'slug' => 'baru']);
    }

    public function test_update_keeps_own_slug_unique_ignoring_self(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ])->assertRedirect(route('admin.categories.index'))->assertSessionMissing('errors');
    }

    public function test_admin_can_delete_unused_category(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))->assertSessionHas('status');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_cannot_be_deleted_when_used_by_items(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        Item::factory()->for($category)->create();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseCount('items', 1);
    }

<<<<<<< HEAD
    public function test_category_cannot_be_deleted_when_it_has_removed_items_with_history(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();
        $item->delete();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_non_admin_cannot_access_category_features(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->get(route('admin.categories.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.create'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.show', $category))->assertForbidden();
        $this->actingAs($user)->get(route('admin.categories.edit', $category))->assertForbidden();
        $this->actingAs($user)->post(route('admin.categories.store'), ['name' => 'X'])->assertForbidden();
        $this->actingAs($user)->put(route('admin.categories.update', $category), ['name' => 'X'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.categories.destroy', $category))->assertForbidden();

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_guest_cannot_access_category_features(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirect(route('login'));
    }
}
