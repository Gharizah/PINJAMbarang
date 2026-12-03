<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function item(array $overrides = []): Item
    {
        return Item::factory()->for(Category::factory())->create(array_merge(['status' => 'tersedia'], $overrides));
    }

    public function test_user_can_select_available_item_and_submit_loan(): void
    {
        $user = User::factory()->create(['name' => 'Budi']);
        $item = $this->item();

<<<<<<< HEAD
        $this->actingAs($user)->get(route('loans.create', ['item' => $item->id]))
            ->assertOk()
            ->assertSee('name="borrow_time"', false)
            ->assertSee('name="return_time"', false);
=======
        $this->actingAs($user)->get(route('loans.create', ['item' => $item->id]))->assertOk();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        $response = $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'borrower_name' => 'Budi Santoso',
            'borrow_date' => now()->toDateString(),
<<<<<<< HEAD
            'borrow_time' => '09:15',
            'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '16:45',
=======
            'return_date' => now()->addWeek()->toDateString(),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'purpose' => 'Praktikum kelas XII',
            'responsibility' => '1',
            'notes' => 'Catatan',
        ]);

        $response->assertRedirect();
        $loan = Loan::firstOrFail();
        $this->assertSame('menunggu', $loan->status);
        $this->assertSame('Budi Santoso', $loan->borrower_name); // nama peminjam diisi user
        $this->assertTrue($loan->responsibility); // tanggung jawab
        $this->assertSame($item->id, $loan->item_id);
        $this->assertSame($user->id, $loan->user_id);
    }

<<<<<<< HEAD
    public function test_new_loan_request_does_not_create_notifications(): void
    {
        $user = User::factory()->create();
        $item = $this->item();

        $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id,
            'borrow_date' => now()->toDateString(),
            'borrow_time' => '09:00',
            'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '17:00',
            'purpose' => 'Keperluan sekolah',
            'responsibility' => '1',
        ])->assertRedirect();

        $this->assertDatabaseCount('notifications', 0);
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_cannot_submit_loan_for_unavailable_item(): void
    {
        $user = User::factory()->create();
        $item = $this->item(['status' => 'dipinjam']);

        $this->actingAs($user)->post(route('loans.store'), [
            'item_id' => $item->id, 'borrower_name' => 'X', 'borrow_date' => now()->toDateString(),
<<<<<<< HEAD
            'borrow_time' => '09:00', 'return_date' => now()->addWeek()->toDateString(),
            'return_time' => '17:00', 'purpose' => 'X', 'responsibility' => '1',
=======
            'return_date' => now()->addWeek()->toDateString(), 'purpose' => 'X', 'responsibility' => '1',
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        ])->assertSessionHas('error');

        $this->assertDatabaseCount('loans', 0);
    }

<<<<<<< HEAD
    public function test_return_time_must_follow_borrow_time(): void
    {
        $user = User::factory()->create();
        $item = $this->item();
        $today = now()->toDateString();

        $this->actingAs($user)
            ->from(route('loans.create'))
            ->post(route('loans.store'), [
                'item_id' => $item->id,
                'borrow_date' => $today,
                'borrow_time' => '15:00',
                'return_date' => $today,
                'return_time' => '14:59',
                'purpose' => 'Keperluan sekolah',
                'responsibility' => '1',
            ])
            ->assertRedirect(route('loans.create'))
            ->assertSessionHasErrors('return_time');

        $this->assertDatabaseCount('loans', 0);
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_user_sees_own_loan_status(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->for($this->item())->create(['status' => 'menunggu']);

        $this->actingAs($user)->get(route('loans.index'))->assertOk()->assertSee($loan->loan_code)->assertSee('Menunggu');
        $this->actingAs($user)->get(route('loans.show', $loan))->assertOk()->assertSee($loan->loan_code);
    }

    public function test_user_can_cancel_pending_loan(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->for($this->item())->create(['status' => 'menunggu']);

        $this->actingAs($user)->post(route('loans.cancel', $loan))
            ->assertRedirect(route('loans.index'))->assertSessionHas('status');

        $this->assertDatabaseMissing('loans', ['id' => $loan->id]);
    }

    public function test_user_cannot_cancel_non_pending_loan(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->for($this->item())->create(['status' => 'dipinjam']);

<<<<<<< HEAD
        $this->actingAs($user)
            ->from(route('loans.index'))
            ->post(route('loans.cancel', $loan))
            ->assertRedirect(route('loans.index'))
            ->assertSessionHas('error', 'Hanya peminjaman berstatus menunggu yang dapat dibatalkan.');
=======
        $this->actingAs($user)->post(route('loans.cancel', $loan))->assertForbidden(); // policy cancel false untuk non-menunggu
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'dipinjam']);
    }

    public function test_user_cannot_cancel_others_loan(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $loan = Loan::factory()->for($owner, 'user')->for($this->item())->create(['status' => 'menunggu']);

        $this->actingAs($other)->post(route('loans.cancel', $loan))->assertForbidden();
        $this->assertDatabaseHas('loans', ['id' => $loan->id]);
    }

    public function test_admin_sees_all_submissions(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item();
        Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'menunggu']);
        Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'dipinjam']);

        $response = $this->actingAs($admin)->get(route('admin.loans.index'))->assertOk();
        $this->assertSame(2, $response->viewData('loans')->count());

        // filter status dipinjam
        $this->actingAs($admin)->get(route('admin.loans.index', ['status' => 'dipinjam']))
            ->assertOk()->assertViewHas('loans', fn ($loans) => $loans->count() === 1);
    }

    public function test_admin_can_approve_pending_loan(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'menunggu']);

        $this->actingAs($admin)->post(route('admin.loans.approve', $loan))->assertSessionHas('status');

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'dipinjam', 'approved_by' => $admin->id]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'dipinjam']); // barang jadi dipinjam
<<<<<<< HEAD
        $this->assertDatabaseCount('notifications', 0);
=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_admin_can_reject_pending_loan(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'menunggu']);

        $this->actingAs($admin)->post(route('admin.loans.reject', $loan))->assertSessionHas('status');

        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'ditolak', 'approved_by' => $admin->id]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']); // barang tetap tersedia
    }

    public function test_admin_can_process_return(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item(['status' => 'dipinjam']);
        $loan = Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'dipinjam']);

        $this->actingAs($admin)->post(route('admin.loans.return', $loan))->assertSessionHas('status');

        $loan->refresh();
        $this->assertSame('selesai', $loan->status);
        $this->assertNotNull($loan->returned_at);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']); // barang kembali tersedia
    }

    public function test_admin_can_view_active_and_history(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item();
        Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'dipinjam']);
        Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'selesai']);

        // sedang dipinjam
        $this->actingAs($admin)->get(route('admin.loans.index', ['status' => 'dipinjam']))
            ->assertOk()->assertViewHas('loans', fn ($l) => $l->count() === 1);
        // riwayat (selesai)
        $this->actingAs($admin)->get(route('admin.loans.index', ['status' => 'selesai']))
            ->assertOk()->assertViewHas('loans', fn ($l) => $l->count() === 1);
    }

    public function test_admin_workflow_requires_admin(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->for($this->item())->create(['status' => 'menunggu']);

        $this->actingAs($user)->get(route('admin.loans.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.loans.approve', $loan))->assertForbidden();
        $this->actingAs($user)->post(route('admin.loans.reject', $loan))->assertForbidden();
        $this->actingAs($user)->post(route('admin.loans.return', $loan))->assertForbidden();
    }

    public function test_approve_reject_return_require_pending_or_active_state(): void
    {
        $admin = User::factory()->admin()->create();
        $item = $this->item();
        $loan = Loan::factory()->for(User::factory(), 'user')->for($item)->create(['status' => 'selesai']);

        $this->actingAs($admin)->post(route('admin.loans.approve', $loan))->assertSessionHas('error');
        $this->actingAs($admin)->post(route('admin.loans.reject', $loan))->assertSessionHas('error');
        $this->actingAs($admin)->post(route('admin.loans.return', $loan))->assertSessionHas('error');
    }
}
