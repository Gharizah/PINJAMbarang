<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Feature test utama PINJAMbarang.
 * Database testing terisolasi: RefreshDatabase + testing DB (sqlite :memory: / test DB).
 */
class PINJAMbarangFeatureTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'password';

    private function admin(array $overrides = []): User
    {
        return User::factory()->admin()->create(array_merge([
            'password' => Hash::make(self::PASSWORD),
            'is_active' => true,
        ], $overrides));
    }

    private function user(array $overrides = []): User
    {
        return User::factory()->siswa()->create(array_merge([
            'password' => Hash::make(self::PASSWORD),
            'is_active' => true,
        ], $overrides));
    }

    private function item(array $overrides = [], ?Category $category = null): Item
    {
        $category ??= Category::factory()->create();

        return Item::factory()->for($category)->create(array_merge(['status' => 'tersedia'], $overrides));
    }

    /** 1. Admin dapat login. */
    public function test_admin_can_login(): void
    {
        $admin = $this->admin(['email' => 'admin@example.com', 'username' => 'admin']);

        $this->post(route('login.store'), ['login' => $admin->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    /** 2. User dapat login. */
    public function test_user_can_login(): void
    {
        $user = $this->user(['email' => 'siswa@example.com', 'username' => 'siswa']);

        $this->post(route('login.store'), ['login' => $user->email, 'password' => self::PASSWORD])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    /** 3. User tidak dapat mengakses dashboard admin. */
    public function test_user_cannot_access_admin_dashboard(): void
    {
        $user = $this->user();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    /** 4. Admin dapat membuat kategori. */
    public function test_admin_can_create_category(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Elektronik',
            'description' => 'Barang elektronik',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Elektronik', 'slug' => 'elektronik']);
    }

    /** 5. Admin dapat membuat barang. */
    public function test_admin_can_create_item(): void
    {
        $admin = $this->admin();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.items.store'), [
            'category_id' => $category->id,
            'code' => 'PRJ-001',
            'name' => 'Proyektor Epson',
            'owner_name' => 'Lab Komputer',
            'location' => 'Ruang Lab A',
            'description' => 'Proyektor presentasi',
            'status' => 'tersedia',
        ])->assertRedirect(route('admin.items.index'));

        $this->assertDatabaseHas('items', [
            'category_id' => $category->id,
            'code' => 'PRJ-001',
            'name' => 'Proyektor Epson',
            'owner_name' => 'Lab Komputer',
            'status' => 'tersedia',
        ]);
    }

    /** 6. User dapat mengajukan peminjaman. */
    public function test_user_can_submit_loan(): void
    {
        $user = $this->user(['name' => 'Budi']);
        $item = $this->item(['status' => 'tersedia']);

        $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'borrower_name' => 'Budi Santoso',
            'borrow_date' => now()->toDateString(),
<<<<<<< HEAD
            'borrow_time' => '09:00',
            'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '17:00',
=======
            'return_date' => now()->addWeek()->toDateString(),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'purpose' => 'Praktikum',
            'responsibility' => '1',
        ])->assertRedirect();

        $loan = Loan::firstOrFail();
        $this->assertSame('menunggu', $loan->status);
        $this->assertSame($user->id, $loan->user_id);
        $this->assertSame($item->id, $loan->item_id);
        $this->assertSame('Budi Santoso', $loan->borrower_name);
    }

    /** 7. User tidak dapat melihat peminjaman milik user lain. */
    public function test_user_cannot_view_others_loan(): void
    {
        $owner = $this->user();
        $other = $this->user();
        $loan = Loan::factory()->for($owner, 'user')->for($this->item())->create(['status' => 'menunggu']);

        $this->actingAs($other)->get(route('loans.show', $loan))->assertForbidden();
    }

    /** 8 + 9. Admin dapat menyetujui peminjaman; status item berubah menjadi dipinjam. */
    public function test_admin_can_approve_loan_and_item_becomes_borrowed(): void
    {
        $admin = $this->admin();
        $borrower = $this->user();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'menunggu']);

        $this->actingAs($admin)->post(route('admin.loans.approve', $loan))->assertSessionHas('status');

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'dipinjam', 'approved_by' => $admin->id]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'dipinjam']);
    }

    /** 10 + 11. Admin dapat memproses pengembalian; status item berubah menjadi tersedia. */
    public function test_admin_can_process_return_and_item_becomes_available(): void
    {
        $admin = $this->admin();
        $borrower = $this->user();
        $item = $this->item(['status' => 'dipinjam']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'dipinjam', 'returned_at' => null]);

        $this->actingAs($admin)->post(route('admin.loans.return', $loan))->assertSessionHas('status');

        $loan->refresh();
        $this->assertSame('selesai', $loan->status);
        $this->assertNotNull($loan->returned_at);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']);
    }

    /** 12. Validation gagal untuk data yang tidak lengkap. */
    public function test_validation_fails_for_incomplete_data(): void
    {
        $admin = $this->admin();
        $user = $this->user();
        $category = Category::factory()->create();

        // kategori tidak lengkap
        $this->actingAs($admin)->post(route('admin.categories.store'), [])->assertSessionHasErrors('name');
        // barang tidak lengkap
        $this->actingAs($admin)->post(route('admin.items.store'), ['category_id' => $category->id])->assertSessionHasErrors(['code', 'name', 'owner_name', 'status']);
        // peminjaman tidak lengkap
<<<<<<< HEAD
        $this->actingAs($user)->post(route('loans.store'), ['item_id' => null])->assertSessionHasErrors(['item_id', 'borrow_date', 'borrow_time', 'return_date', 'return_time', 'purpose', 'responsibility']);
=======
        $this->actingAs($user)->post(route('loans.store'), ['item_id' => null])->assertSessionHasErrors(['item_id', 'borrow_date', 'return_date', 'purpose', 'responsibility']);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        // login tidak lengkap
        $this->app['auth']->forgetGuards();
        $this->post(route('login.store'), [])->assertSessionHasErrors(['login', 'password']);
    }

    /** Isolasi DB: test tidak berbagi state. */
    public function test_database_isolation(): void
    {
        $this->user();

        // snapshot dalam test ini
        $this->assertSame(1, DB::table('users')->count());
    }

    public function test_database_isolation_partner(): void
    {
        // test lain tidak melihat data test_database_isolation
        $this->assertSame(0, DB::table('users')->count());
    }
}
