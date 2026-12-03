<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

<<<<<<< HEAD
    public function test_admin_management_routes_are_protected_by_middleware(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();
        $loan = Loan::factory()->for($user, 'user')->for($item)->create(['status' => 'menunggu']);
        $otherUser = User::factory()->create();

        $this->actingAs($user);

        $this->get(route('admin.items.index'))->assertForbidden();
        $this->post(route('admin.items.store'), [])->assertForbidden();
        $this->get(route('admin.categories.index'))->assertForbidden();
        $this->post(route('admin.categories.store'), [])->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
        $this->delete(route('admin.users.destroy', $otherUser))->assertForbidden();
        $this->get(route('admin.loans.index'))->assertForbidden();
        $this->post(route('admin.loans.approve', $loan))->assertForbidden();
        $this->post(route('admin.loans.reject', $loan))->assertForbidden();
        $this->post(route('admin.loans.return', $loan))->assertForbidden();
        $this->get(route('admin.loans.report'))->assertForbidden();
        $this->get(route('admin.loans.report.excel'))->assertForbidden();
        $this->get(route('admin.loans.report.pdf'))->assertForbidden();

        $this->assertDatabaseHas('items', ['id' => $item->id]);
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
        $this->assertDatabaseHas('users', ['id' => $otherUser->id]);
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'menunggu']);
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_user_cannot_access_admin_item_crud(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();

        $this->actingAs($user)->get(route('admin.items.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.create'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.show', $item))->assertForbidden();
        $this->actingAs($user)->get(route('admin.items.edit', $item))->assertForbidden();

        $this->actingAs($user)->post(route('admin.items.store'), $this->itemPayload($category->id))->assertForbidden();
        $this->actingAs($user)->put(route('admin.items.update', $item), $this->itemPayload($category->id))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.items.destroy', $item))->assertForbidden();

        // Tidak ada perubahan di DB.
        $this->assertDatabaseCount('items', 1);
        $this->assertNotNull($item->fresh());
    }

    public function test_admin_can_access_admin_item_crud(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::factory()->create();

        $this->actingAs($admin)->get(route('admin.items.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.items.create'))->assertOk();

        // CREATE
        $this->actingAs($admin)->post(route('admin.items.store'), $this->itemPayload($category->id))->assertRedirect(route('admin.items.index'));
        $this->assertDatabaseHas('items', ['code' => 'ITM-ADMIN-001']);

        $item = Item::where('code', 'ITM-ADMIN-001')->firstOrFail();

        // READ + EDIT
        $this->actingAs($admin)->get(route('admin.items.show', $item))->assertOk();
        $this->actingAs($admin)->get(route('admin.items.edit', $item))->assertOk();

        // UPDATE
        $this->actingAs($admin)->put(route('admin.items.update', $item), array_merge($this->itemPayload($category->id), ['name' => 'Barang Diubah']))
            ->assertRedirect(route('admin.items.index'));
        $this->assertSame('Barang Diubah', $item->fresh()->name);

        // DELETE
        $this->actingAs($admin)->delete(route('admin.items.destroy', $item))->assertRedirect(route('admin.items.index'));
<<<<<<< HEAD
        $this->assertSoftDeleted('items', ['id' => $item->id]);
=======
        $this->assertDatabaseMissing('items', ['id' => $item->id]);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_user_can_view_own_loan(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->create();

        $this->actingAs($user)->get(route('loans.show', $loan))->assertOk();
    }

    public function test_user_cannot_view_others_loan(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $loan = Loan::factory()->for($owner, 'user')->create();

        $this->actingAs($other)->get(route('loans.show', $loan))->assertForbidden();
    }

    public function test_user_loans_index_only_lists_own_loans(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

<<<<<<< HEAD
        $ownLoans = Loan::factory()->for($user, 'user')->count(16)->create();
=======
        $ownLoan = Loan::factory()->for($user, 'user')->create();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        Loan::factory()->for($other, 'user')->create();

        $response = $this->actingAs($user)->get(route('loans.index'))->assertOk();

        $loans = $response->viewData('loans');
<<<<<<< HEAD
        $this->assertCount(16, $loans);
        $this->assertTrue($loans->every(fn (Loan $loan) => $loan->user_id === $user->id));
        $response->assertSee('data-datatable', false);
=======
        $this->assertCount(1, $loans);
        $this->assertTrue($loans->contains($ownLoan));
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_admin_can_view_any_loan(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $owner = User::factory()->create();
        $loan = Loan::factory()->for($owner, 'user')->create();

        $this->actingAs($admin)->get(route('loans.show', $loan))->assertOk();
    }

    /**
     * @return array<string, mixed>
     */
    private function itemPayload(int $categoryId): array
    {
        return [
            'category_id' => $categoryId,
            'code' => 'ITM-ADMIN-001',
            'name' => 'Barang Admin',
            'owner_name' => 'Admin',
            'location' => 'Gudang',
            'description' => 'Deskripsi',
            'status' => 'tersedia',
        ];
    }
}
