<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ItemCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(int $categoryId, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $categoryId,
            'code' => 'ITM-001',
            'name' => 'Proyektor Epson',
            'owner_name' => 'Lab Komputer',
            'location' => 'Ruang Lab A',
            'description' => 'Proyektor presentasi',
            'status' => 'tersedia',
        ], $overrides);
    }

<<<<<<< HEAD
    public function test_admin_can_list_all_items_with_eager_loaded_category_for_datatables(): void
=======
    public function test_admin_can_list_items_with_eager_loaded_category_and_pagination(): void
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    {
        $admin = $this->admin();
        Item::factory()->for(Category::factory())->count(20)->create();

        $response = $this->actingAs($admin)->get(route('admin.items.index'))->assertOk();
        $items = $response->viewData('items');

<<<<<<< HEAD
        $this->assertSame(20, $items->count());
        $this->assertTrue($items->every(fn (Item $item) => $item->relationLoaded('category')));
        $response->assertSee('data-datatable', false);
=======
        $this->assertSame(15, $items->count());
        $this->assertSame(2, $items->lastPage());
        $this->assertTrue($items->every(fn (Item $item) => $item->relationLoaded('category')));
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_admin_can_filter_search_and_sort_items(): void
    {
        $admin = $this->admin();
        $elektronik = Category::factory()->create(['name' => 'Elektronik']);
        $furniture = Category::factory()->create(['name' => 'Furniture']);

        Item::factory()->for($elektronik)->create(['name' => 'Zebra', 'code' => 'E-1', 'status' => 'tersedia']);
        Item::factory()->for($elektronik)->create(['name' => 'Alpha', 'code' => 'E-2', 'status' => 'dipinjam']);
        Item::factory()->for($furniture)->create(['name' => 'Meja', 'code' => 'F-1', 'status' => 'rusak']);

        // pencarian nama
        $this->actingAs($admin)->get(route('admin.items.index', ['search' => 'Zebra']))->assertOk()->assertSee('Zebra')->assertDontSee('Meja');
        // pencarian kode
        $this->actingAs($admin)->get(route('admin.items.index', ['search' => 'F-1']))->assertOk()->assertSee('Meja')->assertDontSee('Zebra');
        // filter kategori
        $this->actingAs($admin)->get(route('admin.items.index', ['category' => $elektronik->id]))->assertOk()->assertSee('Zebra')->assertDontSee('Meja');
        // filter status
        $this->actingAs($admin)->get(route('admin.items.index', ['status' => 'rusak']))->assertOk()->assertSee('Meja')->assertDontSee('Zebra');
        // pengurutan
        $names = $this->actingAs($admin)->get(route('admin.items.index', ['sort' => 'name_asc', 'category' => $elektronik->id]))
            ->assertOk()->viewData('items')->pluck('name')->all();
        $this->assertSame(['Alpha', 'Zebra'], $names);
    }

    public function test_admin_can_create_item(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id))
            ->assertRedirect(route('admin.items.index'))->assertSessionHas('status');

        $this->assertDatabaseHas('items', [
            'category_id' => $category->id, 'code' => 'ITM-001', 'name' => 'Proyektor Epson',
            'owner_name' => 'Lab Komputer', 'location' => 'Ruang Lab A', 'status' => 'tersedia',
        ]);
    }

    public function test_create_validation_required_and_unique_code(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        // field wajib
        $this->actingAs($admin)->post(route('admin.items.store'), ['category_id' => $category->id])
            ->assertSessionHasErrors(['code', 'name', 'owner_name', 'status']);

        // kode unik
        Item::factory()->for($category)->create(['code' => 'ITM-001']);
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, ['code' => 'ITM-001']))
            ->assertSessionHasErrors('code');

        // kategori harus ada
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload(99999))
            ->assertSessionHasErrors('category_id');

        // status harus valid
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, ['status' => 'salah', 'code' => 'ITM-X']))
            ->assertSessionHasErrors('status');
    }

    public function test_admin_can_upload_photo_on_create(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, [
            'photo' => UploadedFile::fake()->image('proyektor.png', 200, 200),
        ]))->assertRedirect(route('admin.items.index'));

        $item = Item::firstOrFail();
        $this->assertNotNull($item->photo);
        $this->assertStringContainsString('/storage/items/', $item->photo);

        // file tersimpan di disk public/items
        $path = preg_replace('#^.*/storage/#', '', $item->photo);
        Storage::disk('public')->assertExists($path);
    }

    public function test_photo_validation_rejects_non_image_and_oversized_file(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = Category::factory()->create();

        // bukan gambar
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, [
            'photo' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            'code' => 'ITM-PHP',
        ]))->assertSessionHasErrors('photo');

        // ekstensi tidak diizinkan
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, [
            'photo' => UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'),
            'code' => 'ITM-PDF',
        ]))->assertSessionHasErrors('photo');

        // terlalu besar (> 2 MB)
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, [
            'photo' => UploadedFile::fake()->image('big.png')->size(5000),
            'code' => 'ITM-BIG',
        ]))->assertSessionHasErrors('photo');

        $this->assertDatabaseCount('items', 0);
    }

    public function test_admin_can_update_item_and_replace_photo(): void
    {
        Storage::fake('public');
        $admin = $this->admin();
        $category = Category::factory()->create();

        // buat dengan foto
        $this->actingAs($admin)->post(route('admin.items.store'), $this->payload($category->id, [
            'photo' => UploadedFile::fake()->image('lama.png'),
        ]));
        $item = Item::firstOrFail();
        $oldPath = preg_replace('#^.*/storage/#', '', $item->photo);

        $oldPhoto = $item->photo;

        // update data + ganti foto
        $this->actingAs($admin)->put(route('admin.items.update', $item), $this->payload($category->id, [
            'name' => 'Proyektor Baru', 'code' => 'ITM-001', 'photo' => UploadedFile::fake()->image('baru.png'),
        ]))->assertRedirect(route('admin.items.index'))->assertSessionHas('status');

        $item->refresh();
        $this->assertSame('Proyektor Baru', $item->name);
        $this->assertNotSame($oldPhoto, $item->photo); // foto diganti (nama file disimpan acak oleh storage)
        // file baru ada, file lama dihapus
        $newPath = preg_replace('#^.*/storage/#', '', $item->photo);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
    }

<<<<<<< HEAD
    public function test_admin_can_remove_unused_item_from_catalog(): void
=======
    public function test_admin_can_delete_unused_item(): void
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    {
        Storage::fake('public');
        $admin = $this->admin();
        $item = Item::factory()->for(Category::factory())->create(['status' => 'tersedia']);

        $this->actingAs($admin)->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'))->assertSessionHas('status');

<<<<<<< HEAD
        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_admin_can_remove_damaged_item_with_completed_loan_history(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $item = Item::factory()->for(Category::factory())->create([
            'name' => 'Barang Rusak',
            'status' => 'rusak',
        ]);
        $loan = Loan::factory()->for($item)->for($user, 'user')->create(['status' => 'selesai']);

        $this->actingAs($admin)->delete(route('admin.items.destroy', $item))
            ->assertRedirect(route('admin.items.index'))
            ->assertSessionHas('status', 'Barang dihapus dari katalog. Riwayat peminjaman tetap disimpan.');

        $this->assertSoftDeleted('items', ['id' => $item->id]);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'item_id' => $item->id]);
        $this->assertSame($item->id, $loan->fresh()->item->id);
        $this->actingAs($admin)->get(route('admin.items.index'))->assertDontSee('Barang Rusak');
=======
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_item_cannot_be_deleted_when_currently_borrowed(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();

        // status barang dipinjam
        $item = Item::factory()->for(Category::factory())->create(['status' => 'dipinjam']);
        $this->actingAs($admin)->delete(route('admin.items.destroy', $item))->assertSessionHas('error');
        $this->assertDatabaseHas('items', ['id' => $item->id]);

        // loan aktif 'dipinjam'
        $item2 = Item::factory()->for(Category::factory())->create(['status' => 'tersedia']);
        Loan::factory()->for($item2)->for($user, 'user')->create(['status' => 'dipinjam']);
        $this->actingAs($admin)->delete(route('admin.items.destroy', $item2))->assertSessionHas('error');
        $this->assertDatabaseHas('items', ['id' => $item2->id]);
<<<<<<< HEAD

        // Pengajuan yang masih menunggu juga harus diselesaikan sebelum barang dihapus.
        $item3 = Item::factory()->for(Category::factory())->create(['status' => 'tersedia']);
        Loan::factory()->for($item3)->for($user, 'user')->create(['status' => 'menunggu']);
        $this->actingAs($admin)->delete(route('admin.items.destroy', $item3))->assertSessionHas('error');
        $this->assertDatabaseHas('items', ['id' => $item3->id]);
=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_item_crud_is_admin_only(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();

        $this->actingAs($user)->get(route('admin.items.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.create'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.items.store'), $this->payload($category->id))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.show', $item))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.edit', $item))->assertForbidden();
        $this->actingAs($user)->put(route('admin.items.update', $item), $this->payload($category->id))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.items.destroy', $item))->assertForbidden();

        // guest (logout dulu; actingAs persist di test)
        $this->app['auth']->forgetGuards();
        $this->get(route('admin.items.index'))->assertRedirect(route('login'));

        $this->assertDatabaseCount('items', 1);
    }
}
