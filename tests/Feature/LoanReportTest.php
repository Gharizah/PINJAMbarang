<?php

namespace Tests\Feature;

use App\Exports\LoanReport;
use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class LoanReportTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function makeLoan(array $loanOverrides = [], array $itemOverrides = [], ?Category $category = null): Loan
    {
        $category ??= Category::factory()->create();
        $item = Item::factory()->for($category)->create(array_merge(['status' => 'tersedia'], $itemOverrides));

        return Loan::factory()->for(User::factory(), 'user')->for($item)->create($loanOverrides);
    }

    public function test_report_columns(): void
    {
        $this->assertSame([
<<<<<<< HEAD
            'Kode Peminjaman', 'Nama Peminjam', 'Nama Barang', 'Kategori', 'Tanggal dan Jam Peminjaman',
            'Rencana Tanggal dan Jam Pengembalian', 'Tanggal Pengembalian Aktual', 'Tujuan Peminjaman', 'Status', 'Nama Approver',
        ], LoanReport::headings());
    }

    public function test_report_includes_borrow_and_return_times(): void
    {
        $loan = $this->makeLoan([
            'borrow_date' => '2026-03-10',
            'borrow_time' => '09:15:00',
            'return_date' => '2026-03-10',
            'return_time' => '16:45:00',
        ]);

        $row = LoanReport::mapRow($loan);

        $this->assertSame('2026-03-10 09:15', $row['tanggal_peminjaman']);
        $this->assertSame('2026-03-10 16:45', $row['rencana_tanggal_pengembalian']);
    }

=======
            'Kode Peminjaman', 'Nama Peminjam', 'Nama Barang', 'Kategori', 'Tanggal Peminjaman',
            'Rencana Tanggal Pengembalian', 'Tanggal Pengembalian Aktual', 'Tujuan Peminjaman', 'Status', 'Nama Approver',
        ], LoanReport::headings());
    }

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_report_web_page_renders_with_filters(): void
    {
        $admin = $this->admin();
        $this->makeLoan(['status' => 'menunggu', 'borrow_date' => '2026-01-10']);
        $this->makeLoan(['status' => 'selesai', 'borrow_date' => '2026-02-10']);

        $this->actingAs($admin)->get(route('admin.loans.report', ['status' => 'selesai']))
            ->assertOk()->assertViewHas('loans', fn ($l) => $l->count() === 1);
    }

<<<<<<< HEAD
    public function test_report_keeps_item_details_after_item_is_removed_from_catalog(): void
    {
        $admin = $this->admin();
        $loan = $this->makeLoan(['status' => 'selesai']);
        $itemName = $loan->item->name;
        $loan->item->delete();

        $this->actingAs($admin)->get(route('admin.loans.report'))
            ->assertOk()
            ->assertSee($itemName);
    }

=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    public function test_filters_apply_identically_to_web_and_excel(): void
    {
        Excel::fake();
        $admin = $this->admin();
        $elektronik = Category::factory()->create(['name' => 'Elektronik']);
        $furniture = Category::factory()->create(['name' => 'Furniture']);

        // loan 'menunggu' + kategori Elektronik + borrow_date 2026-01-10
        $this->makeLoan(['status' => 'menunggu', 'borrow_date' => '2026-01-10'], [], $elektronik);
        // noise: status lain / kategori lain / tanggal lain
        $this->makeLoan(['status' => 'selesai', 'borrow_date' => '2026-01-10'], [], $elektronik);
        $this->makeLoan(['status' => 'menunggu', 'borrow_date' => '2026-03-10'], [], $elektronik);
        $this->makeLoan(['status' => 'menunggu', 'borrow_date' => '2026-01-10'], [], $furniture);

        $filters = ['status' => 'menunggu', 'from' => '2026-01-01', 'to' => '2026-01-31', 'category' => $elektronik->id];

        // halaman web
        $webCount = $this->actingAs($admin)->get(route('admin.loans.report', $filters))->assertOk()->viewData('loans')->count();

        // ekspor excel dengan filter identik
        $this->actingAs($admin)->get(route('admin.loans.report.excel', $filters))->assertOk();

        $this->assertSame(1, $webCount);

        Excel::matchByRegex();
        Excel::assertDownloaded('/^laporan-peminjaman-.*\.xlsx$/', function ($export) {
            return $export->collection()->count() === 1
                && count($export->headings()) === 10
                && count($export->map($export->collection()->first())) === 10;
        });
    }

    public function test_search_filter_applies_to_web_and_export(): void
    {
        Excel::fake();
        $admin = $this->admin();
        $this->makeLoan(['status' => 'menunggu', 'loan_code' => 'LN-ABC-123']);
        $this->makeLoan(['status' => 'menunggu', 'loan_code' => 'LN-XYZ-999']);

        $filters = ['search' => 'ABC'];

        $webCount = $this->actingAs($admin)->get(route('admin.loans.report', $filters))->assertOk()->viewData('loans')->count();
        $this->assertSame(1, $webCount);

        $this->actingAs($admin)->get(route('admin.loans.report.excel', $filters))->assertOk();
        Excel::matchByRegex();
        Excel::assertDownloaded('/\.xlsx$/', fn ($export) => $export->collection()->count() === 1);
    }

    public function test_excel_export_downloads(): void
    {
        $admin = $this->admin();
        $this->makeLoan(['status' => 'menunggu']);

        $this->actingAs($admin)->get(route('admin.loans.report.excel'))
            ->assertOk()->assertDownload();
    }

    public function test_pdf_export_downloads(): void
    {
        $admin = $this->admin();
        $this->makeLoan(['status' => 'menunggu']);

        $this->actingAs($admin)->get(route('admin.loans.report.pdf'))
            ->assertOk()->assertDownload();
    }

    public function test_export_only_for_admin(): void
    {
        $user = User::factory()->create();
        $this->makeLoan();

        $this->actingAs($user)->get(route('admin.loans.report'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.loans.report.excel'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.loans.report.pdf'))->assertForbidden();

        // guest (logout dulu; actingAs persist di test)
        $this->app['auth']->forgetGuards();
        $this->get(route('admin.loans.report'))->assertRedirect(route('login'));
    }
}
