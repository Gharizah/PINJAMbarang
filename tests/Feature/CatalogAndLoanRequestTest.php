<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogAndLoanRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_searches_by_name_or_code(): void
    {
        $user = User::factory()->create();
        Item::factory()->create(['name' => 'Proyektor Epson', 'code' => 'PRJ-001']);
        Item::factory()->create(['name' => 'Meja Lipat', 'code' => 'MJ-002']);

        $this->actingAs($user)->get(route('catalog.index', ['search' => 'Proyektor']))->assertOk()->assertSee('Proyektor Epson')->assertDontSee('Meja Lipat');
        $this->actingAs($user)->get(route('catalog.index', ['search' => 'MJ-002']))->assertOk()->assertSee('Meja Lipat')->assertDontSee('Proyektor Epson');
    }

    public function test_catalog_filters_category_status_and_sorts(): void
    {
        $user = User::factory()->create();
        $elektronik = Category::factory()->create(['name' => 'Elektronik']);
        $furniture = Category::factory()->create(['name' => 'Furniture']);

        Item::factory()->for($elektronik)->create(['name' => 'Zebra', 'code' => 'E-1', 'status' => 'tersedia']);
        Item::factory()->for($elektronik)->create(['name' => 'Alpha', 'code' => 'E-2', 'status' => 'dipinjam']);
        Item::factory()->for($furniture)->create(['name' => 'Meja', 'code' => 'F-1', 'status' => 'tersedia']);

        // filter kategori
        $this->actingAs($user)->get(route('catalog.index', ['category' => $elektronik->id]))
            ->assertOk()->assertSee('Zebra')->assertSee('Alpha')->assertDontSee('Meja');

        // filter status
        $this->actingAs($user)->get(route('catalog.index', ['status' => 'tersedia']))
            ->assertOk()->assertSee('Zebra')->assertSee('Meja')->assertDontSee('Alpha');

        // pengurutan name_asc
        $response = $this->actingAs($user)->get(route('catalog.index', ['sort' => 'name_asc', 'category' => $elektronik->id]))->assertOk();
        $names = $response->viewData('items')->pluck('name')->all();
        $this->assertSame(['Alpha', 'Zebra'], $names);
    }

    public function test_catalog_eager_loads_category(): void
    {
        $user = User::factory()->create();
        Item::factory()->for(Category::factory())->count(2)->create();

        $response = $this->actingAs($user)->get(route('catalog.index'))->assertOk();
        $items = $response->viewData('items');

        $this->assertTrue($items->every(fn (Item $item) => $item->relationLoaded('category')));
    }

    public function test_catalog_page_safe_for_unavailable_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['status' => 'dipinjam']);

        $this->actingAs($user)->get(route('catalog.show', $item))
            ->assertOk()
            ->assertViewHas('canBorrow', false);
    }

    public function test_user_can_request_loan_for_available_item(): void
    {
        $user = User::factory()->create(['name' => 'Budi']);
        $item = Item::factory()->create(['status' => 'tersedia']);

        $response = $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'purpose' => 'Praktikum',
            'borrow_date' => now()->toDateString(),
<<<<<<< HEAD
            'borrow_time' => '09:30',
            'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '17:00',
=======
            'return_date' => now()->addWeek()->toDateString(),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'responsibility' => '1',
            'notes' => 'Catatan',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('loans', [
            'item_id' => $item->id,
            'user_id' => $user->id,
            'borrower_name' => 'Budi',
            'status' => 'menunggu',
            'responsibility' => 1,
            'purpose' => 'Praktikum',
        ]);

        $loan = Loan::firstOrFail();
        $this->assertStringStartsWith('LN-', $loan->loan_code);
<<<<<<< HEAD
        $this->assertSame('09:30', substr($loan->borrow_time, 0, 5));
        $this->assertSame('17:00', substr($loan->return_time, 0, 5));
=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $this->assertNull($loan->approved_by);
    }

    public function test_cannot_request_loan_for_unavailable_item(): void
    {
        $user = User::factory()->create();
        $item = Item::factory()->create(['status' => 'dipinjam']);

        $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'purpose' => 'Coba',
            'borrow_date' => now()->toDateString(),
<<<<<<< HEAD
            'borrow_time' => '09:00',
            'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '17:00',
=======
            'return_date' => now()->addWeek()->toDateString(),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'responsibility' => '1',
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('loans', 0);
    }

    public function test_admin_dashboard_counts(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        Item::factory()->for($category)->create(['status' => 'tersedia']);
        Item::factory()->for($category)->create(['status' => 'dipinjam']);
        Item::factory()->for($category)->create(['status' => 'rusak']);

        $item = Item::factory()->for($category)->create(['status' => 'tersedia']);
        $user = User::factory()->create();

        Loan::factory()->for($user, 'user')->for($item)->create(['status' => 'menunggu']);
        Loan::factory()->for($user, 'user')->for($item)->create(['status' => 'dipinjam']);
        Loan::factory()->for($user, 'user')->for($item)->create(['status' => 'selesai']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $response->assertViewHas('categoryCount', 1);
        $response->assertViewHas('itemCount', 4);
        $response->assertViewHas('itemAvailableCount', 2);
        $response->assertViewHas('itemBorrowedCount', 1);
        $response->assertViewHas('itemDamagedCount', 1);
        $response->assertViewHas('loanPendingCount', 1);
        $response->assertViewHas('loanActiveCount', 1);
        $response->assertViewHas('loanCompletedCount', 1);
        $response->assertViewHas('recentLoans');
    }
}
