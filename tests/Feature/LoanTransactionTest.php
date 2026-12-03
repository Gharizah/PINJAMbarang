<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
<<<<<<< HEAD
=======
use App\Notifications\LoanNotification;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function item(array $overrides = []): Item
    {
        return Item::factory()->for(Category::factory())->create(array_merge(['status' => 'tersedia'], $overrides));
    }

    public function test_approve_runs_all_steps_in_one_transaction(): void
    {
        $admin = User::factory()->admin()->create();
        $borrower = User::factory()->create();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'menunggu']);

<<<<<<< HEAD
=======
        $notifBefore = DB::table('notifications')->count();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $logBefore = ActivityLog::count();

        $this->actingAs($admin)->post(route('admin.loans.approve', $loan))->assertSessionHas('status');

        // loan -> dipinjam + approved_by
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'dipinjam', 'approved_by' => $admin->id]);
        // item -> dipinjam
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'dipinjam']);
        // activity log dibuat
        $this->assertSame($logBefore + 1, ActivityLog::count());
        $this->assertDatabaseHas('activity_logs', ['user_id' => $admin->id, 'title' => 'Peminjaman disetujui']);
<<<<<<< HEAD
        $this->assertDatabaseCount('notifications', 0);
=======
        // notification dibuat (database channel, notifiable borrower)
        $this->assertSame($notifBefore + 1, DB::table('notifications')->count());
        $this->assertDatabaseHas('notifications', [
            'notifiable_type' => $borrower->getMorphClass(),
            'notifiable_id' => $borrower->id,
            'type' => LoanNotification::class,
        ]);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_approve_rolls_back_when_second_step_fails(): void
    {
        $admin = User::factory()->admin()->create();
        $borrower = User::factory()->create();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'menunggu', 'approved_by' => null]);

<<<<<<< HEAD
=======
        $notifBefore = DB::table('notifications')->count();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $logBefore = ActivityLog::count();

        // Proses kedua (update item) gagal -> semua dibatalkan.
        Item::updating(function () {
            throw new \RuntimeException('simulated second-step failure');
        });

        try {
            $this->withoutExceptionHandling();
            $this->actingAs($admin)->post(route('admin.loans.approve', $loan));
            $this->fail('Exception yang diharapkan tidak terjadi.');
        } catch (\RuntimeException $e) {
            $this->assertSame('simulated second-step failure', $e->getMessage());
        } finally {
            Item::flushEventListeners();
        }

        // Perubahan pertama (loan -> dipinjam + approved_by) DIBATALKAN.
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'menunggu', 'approved_by' => null]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']);
<<<<<<< HEAD
        // Tidak ada activity log yang tertinggal.
        $this->assertSame($logBefore, ActivityLog::count());
        $this->assertDatabaseCount('notifications', 0);
=======
        // Tidak ada activity log / notification yang tertinggal.
        $this->assertSame($logBefore, ActivityLog::count());
        $this->assertSame($notifBefore, DB::table('notifications')->count());
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_approve_rolls_back_when_activity_log_fails(): void
    {
        $admin = User::factory()->admin()->create();
        $borrower = User::factory()->create();
        $item = $this->item(['status' => 'tersedia']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'menunggu', 'approved_by' => null]);

        ActivityLog::creating(function () {
            throw new \RuntimeException('simulated activity-log failure');
        });

        try {
            $this->withoutExceptionHandling();
            $this->actingAs($admin)->post(route('admin.loans.approve', $loan));
            $this->fail('Exception yang diharapkan tidak terjadi.');
        } catch (\RuntimeException $e) {
        } finally {
            ActivityLog::flushEventListeners();
        }

<<<<<<< HEAD
        // loan & item di-rollback ke semula.
=======
        // loan & item di-rollback ke semula; tidak ada notification.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $this->assertDatabaseHas('loans', ['id' => $loan->id, 'status' => 'menunggu', 'approved_by' => null]);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']);
        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_return_runs_all_steps_in_one_transaction(): void
    {
        $admin = User::factory()->admin()->create();
        $borrower = User::factory()->create();
        $item = $this->item(['status' => 'dipinjam']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'dipinjam', 'returned_at' => null]);

<<<<<<< HEAD
=======
        $notifBefore = DB::table('notifications')->count();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $logBefore = ActivityLog::count();

        $this->actingAs($admin)->post(route('admin.loans.return', $loan))->assertSessionHas('status');

        $loan->refresh();
        // loan -> selesai + returned_at
        $this->assertSame('selesai', $loan->status);
        $this->assertNotNull($loan->returned_at);
        // item -> tersedia
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'tersedia']);
<<<<<<< HEAD
        // activity log
        $this->assertSame($logBefore + 1, ActivityLog::count());
        $this->assertDatabaseHas('activity_logs', ['user_id' => $admin->id, 'title' => 'Pengembalian diproses']);
        $this->assertDatabaseCount('notifications', 0);
=======
        // activity log + notification
        $this->assertSame($logBefore + 1, ActivityLog::count());
        $this->assertDatabaseHas('activity_logs', ['user_id' => $admin->id, 'title' => 'Pengembalian diproses']);
        $this->assertSame($notifBefore + 1, DB::table('notifications')->count());
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_return_rolls_back_when_a_later_step_fails(): void
    {
        $admin = User::factory()->admin()->create();
        $borrower = User::factory()->create();
        $item = $this->item(['status' => 'dipinjam']);
        $loan = Loan::factory()->for($borrower, 'user')->for($item)->create(['status' => 'dipinjam', 'returned_at' => null]);

<<<<<<< HEAD
=======
        $notifBefore = DB::table('notifications')->count();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $logBefore = ActivityLog::count();

        ActivityLog::creating(function () {
            throw new \RuntimeException('simulated activity-log failure');
        });

        try {
            $this->withoutExceptionHandling();
            $this->actingAs($admin)->post(route('admin.loans.return', $loan));
            $this->fail('Exception yang diharapkan tidak terjadi.');
        } catch (\RuntimeException $e) {
        } finally {
            ActivityLog::flushEventListeners();
        }

        // Perubahan pertama DIBATALKAN: loan tetap dipinjam, returned_at null, item tetap dipinjam.
        $loan->refresh();
        $this->assertSame('dipinjam', $loan->status);
        $this->assertNull($loan->returned_at);
        $this->assertDatabaseHas('items', ['id' => $item->id, 'status' => 'dipinjam']);
        $this->assertSame($logBefore, ActivityLog::count());
<<<<<<< HEAD
        $this->assertDatabaseCount('notifications', 0);
=======
        $this->assertSame($notifBefore, DB::table('notifications')->count());
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    public function test_activity_log_is_append_only_via_db_trigger(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            $this->markTestSkipped('Trigger hanya untuk MySQL.');
        }

        $user = User::factory()->create();
        $log = ActivityLog::create(['user_id' => $user->id, 'title' => 'X', 'message' => 'Y']);

        // update diblokir trigger
        try {
            DB::table('activity_logs')->where('id', $log->id)->update(['title' => 'hack']);
            $this->fail('Trigger append-only tidak mencegah update.');
        } catch (QueryException $e) {
            $this->assertTrue(true);
        }

        // delete diblokir trigger
        try {
            DB::table('activity_logs')->where('id', $log->id)->delete();
            $this->fail('Trigger append-only tidak mencegah delete.');
        } catch (QueryException $e) {
            $this->assertTrue(true);
        }

        $this->assertDatabaseHas('activity_logs', ['id' => $log->id, 'title' => 'X']);
    }
}
