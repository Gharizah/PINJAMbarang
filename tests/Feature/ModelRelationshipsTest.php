<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
<<<<<<< HEAD
=======
use App\Models\Announcement;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_has_many_items(): void
    {
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();

        $this->assertInstanceOf(Collection::class, $category->items);
        $this->assertTrue($category->items->contains($item));
    }

    public function test_item_belongs_to_category(): void
    {
        $category = Category::factory()->create();
        $item = Item::factory()->for($category)->create();

        $this->assertTrue($item->category->is($category));
    }

    public function test_item_has_many_loans(): void
    {
        $item = Item::factory()->create();
        $loan = Loan::factory()->for($item)->create();

        $this->assertTrue($item->loans->contains($loan));
    }

    public function test_user_has_many_loans(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->create();

        $this->assertTrue($user->loans->contains($loan));
    }

    public function test_loan_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $loan = Loan::factory()->for($user, 'user')->create();

        $this->assertTrue($loan->user->is($user));
    }

    public function test_loan_belongs_to_item(): void
    {
        $item = Item::factory()->create();
        $loan = Loan::factory()->for($item)->create();

        $this->assertTrue($loan->item->is($item));
    }

    public function test_loan_belongs_to_user_as_approver(): void
    {
        $approver = User::factory()->create();
        $loan = Loan::factory()->create(['approved_by' => $approver->id]);

        $this->assertTrue($loan->approver->is($approver));
        $this->assertTrue($approver->approvedLoans->contains($loan));
    }

    public function test_loan_date_and_boolean_casts(): void
    {
        $loan = Loan::factory()->create([
            'borrow_date' => '2026-01-01',
            'return_date' => '2026-01-08',
            'returned_at' => '2026-01-05 10:00:00',
            'responsibility' => true,
        ]);

        $this->assertSame('2026-01-01', $loan->borrow_date->format('Y-m-d'));
        $this->assertSame('2026-01-08', $loan->return_date->format('Y-m-d'));
        $this->assertSame('2026-01-05 10:00:00', $loan->returned_at->format('Y-m-d H:i:s'));
        $this->assertTrue($loan->responsibility);
    }

    public function test_user_boolean_casts(): void
    {
        $user = User::factory()->create(['is_active' => true]);

        $this->assertTrue($user->is_active);
    }

    public function test_activity_log_belongs_to_user_and_has_no_updated_at(): void
    {
        $user = User::factory()->create();
        $log = ActivityLog::factory()->for($user)->create();

        $this->assertTrue($log->user->is($user));
        $this->assertTrue($user->activityLogs->contains($log));
        $this->assertNotNull($log->created_at);
        $this->assertArrayNotHasKey('updated_at', $log->getAttributes());
    }

    public function test_search_scope_on_item(): void
    {
        Item::factory()->create(['name' => 'Proyektor Epson', 'code' => 'PRJ-001']);
        Item::factory()->create(['name' => 'Meja Lipat', 'code' => 'MJ-002']);

        $results = Item::query()->search('Proyektor')->get();

        $this->assertCount(1, $results);
        $this->assertSame('Proyektor Epson', $results->first()->name);
    }

<<<<<<< HEAD
=======
    public function test_announcement_active_scope(): void
    {
        Announcement::factory()->create(['status' => 'aktif']);
        Announcement::factory()->create(['status' => 'arsip']);

        $this->assertCount(1, Announcement::query()->active()->get());
    }

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_factories_create_valid_models(): void
    {
        $category = Category::factory()->create();
        $item = Item::factory()->create();
        $loan = Loan::factory()->create();
<<<<<<< HEAD
=======
        $announcement = Announcement::factory()->create();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $log = ActivityLog::factory()->create();

        $this->assertModelExists($category);
        $this->assertModelExists($item);
        $this->assertModelExists($loan);
<<<<<<< HEAD
=======
        $this->assertModelExists($announcement);
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $this->assertModelExists($log);
    }
}
