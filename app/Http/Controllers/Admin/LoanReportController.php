<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LoanReport;
use App\Exports\LoanReportExport;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Loan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

/**
 * Laporan peminjaman. Hanya admin. Filter identik untuk web + ekspor.
 */
class LoanReportController extends Controller
{
    /**
     * @var array<int, string>
     */
    private const STATUSES = ['menunggu', 'dipinjam', 'selesai', 'ditolak'];

    /**
     * Halaman laporan web + filter.
     */
    public function index(Request $request): View
    {
<<<<<<< HEAD
=======
        $this->authorize('viewAny', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $filters = $this->filters($request);

        $loans = $this->applyFilters(Loan::query(), $filters)
            ->latest()
<<<<<<< HEAD
            ->get();

        return view('admin.loans.report', [
            'loans' => $loans,
            'rows' => $loans->map(fn (Loan $l) => LoanReport::mapRow($l)),
=======
            ->paginate(20)
            ->withQueryString();

        return view('admin.loans.report', [
            'loans' => $loans,
            'rows' => $loans->getCollection()->map(fn (Loan $l) => LoanReport::mapRow($l)),
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'headings' => LoanReport::headings(),
            'categories' => Category::query()->orderBy('name')->get(),
            'statuses' => self::STATUSES,
            'filters' => $filters,
        ]);
    }

    /**
     * Ekspor Excel. Filter sama dengan halaman web.
     */
    public function exportExcel(Request $request): Response
    {
<<<<<<< HEAD
=======
        $this->authorize('viewAny', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $rows = $this->rows($this->filters($request));

        return Excel::download(
            new LoanReportExport($rows),
            'laporan-peminjaman-'.now()->format('Ymd-His').'.xlsx',
            ExcelFormat::XLSX,
        );
    }

    /**
     * Ekspor PDF. Filter sama dengan halaman web.
     */
    public function exportPdf(Request $request): Response
    {
<<<<<<< HEAD
=======
        $this->authorize('viewAny', Loan::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $rows = $this->rows($this->filters($request));

        $pdf = Pdf::loadView('pdf.loan-report', [
            'headings' => LoanReport::headings(),
            'rows' => $rows,
            'filters' => $this->filters($request),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * @param  array{status: ?string, from: ?string, to: ?string, category: ?int, search: ?string}  $filters
     * @return Collection<int, array<string, mixed>>
     */
    private function rows(array $filters): Collection
    {
        return $this->applyFilters(Loan::query(), $filters)
            ->latest()
            ->get()
            ->map(fn (Loan $l) => LoanReport::mapRow($l))
            ->values();
    }

    /**
     * @param  array{status: ?string, from: ?string, to: ?string, category: ?int, search: ?string}  $filters
     */
    private function applyFilters(Builder $query, array $filters): Builder
    {
        return $query
            ->with(['user', 'item.category', 'approver']) // eager loading
            ->when($filters['status'], fn (Builder $q, string $s) => $q->where('status', $s))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->whereDate('borrow_date', '>=', $from))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->whereDate('borrow_date', '<=', $to))
            ->when($filters['category'], fn (Builder $q, int $cat) => $q->whereHas('item', fn (Builder $i) => $i->where('category_id', $cat)))
            ->when($filters['search'], function (Builder $q, string $term) {
                $q->where(function (Builder $q) use ($term) {
                    $q->where('loan_code', 'like', "%{$term}%")
                        ->orWhere('borrower_name', 'like', "%{$term}%")
                        ->orWhere('purpose', 'like', "%{$term}%")
                        ->orWhereHas('item', fn (Builder $i) => $i->where('name', 'like', "%{$term}%")->orWhere('code', 'like', "%{$term}%"))
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', "%{$term}%")->orWhere('username', 'like', "%{$term}%"));
                });
            });
    }

    /**
     * @return array{status: ?string, from: ?string, to: ?string, category: ?int, search: ?string}
     */
    private function filters(Request $request): array
    {
        $status = $request->string('status')->value();

        return [
            'status' => in_array($status, self::STATUSES, true) ? $status : null,
            'from' => $request->string('from')->value() ?: null,
            'to' => $request->string('to')->value() ?: null,
            'category' => $request->integer('category') ?: null,
            'search' => $request->string('search')->trim()->value() ?: null,
        ];
    }
}
