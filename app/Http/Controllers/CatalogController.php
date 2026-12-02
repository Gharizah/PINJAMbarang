<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Sorting yang diizinkan.
     *
     * @var array<string, string>
     */
    private const SORTS = [
        'name_asc' => 'nama A→Z',
        'name_desc' => 'nama Z→A',
        'newest' => 'terbaru',
        'oldest' => 'terlama',
        'code_asc' => 'kode A→Z',
        'status' => 'status',
    ];

    /**
     * Katalog barang dengan pencarian (nama/kode), filter kategori, filter status,
     * pengurutan, pagination, dan eager loading kategori. CRUD admin di area admin.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $categoryId = $request->integer('category') ?: null;
        $status = $request->string('status')->value();
        $status = in_array($status, ['tersedia', 'dipinjam', 'rusak'], true) ? $status : null;
        $sort = array_key_exists($request->string('sort')->value(), self::SORTS) ? $request->string('sort')->value() : 'name_asc';

        $items = Item::query()
            ->with('category') // eager loading relasi kategori
            ->when($search, function (Builder $query, string $term) {
                // pencarian berdasarkan nama ATAU kode
                $query->where(function (Builder $query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->when($categoryId, fn (Builder $query, int $id) => $query->where('category_id', $id))
            ->when($status, fn (Builder $query, string $value) => $query->where('status', $value))
            ->tap(fn (Builder $query) => $this->applySort($query, $sort))
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'items' => $items,
            'categories' => Category::query()->orderBy('name')->get(),
            'statuses' => ['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'rusak' => 'Rusak'],
            'sorts' => self::SORTS,
            'search' => $search,
            'categoryId' => $categoryId,
            'status' => $status,
            'sort' => $sort,
        ]);
    }

    /**
     * Detail barang (eager loading kategori). Tetap aman walau status tidak tersedia.
     */
    public function show(Item $item): View
    {
        return view('catalog.show', [
            'item' => $item->load('category'),
            'canBorrow' => $item->status === 'tersedia',
        ]);
    }

    /**
     * Terapkan pengurutan aman (allowlist).
     */
    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'name_desc' => $query->orderByDesc('name')->orderByDesc('id'),
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            'code_asc' => $query->orderBy('code'),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderBy('name'),
        };
    }
}
