<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Eloquent\Builder;
<<<<<<< HEAD
=======
use Illuminate\Database\QueryException;
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
<<<<<<< HEAD
 * CRUD barang (data master). Hanya admin melalui middleware 'admin'.
=======
 * CRUD barang (data master). Hanya admin (middleware 'admin' + ItemPolicy).
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
 */
class ItemController extends Controller
{
    /**
     * Sorting allowlist.
     *
     * @var array<string, string>
     */
    private const SORTS = [
        'newest' => 'terbaru',
        'oldest' => 'terlama',
        'name_asc' => 'nama A→Z',
        'name_desc' => 'nama Z→A',
        'code_asc' => 'kode A→Z',
        'code_desc' => 'kode Z→A',
        'status' => 'status',
    ];

    /**
     * Disk untuk upload foto.
     */
    private const DISK = 'public';

    /**
<<<<<<< HEAD
     * Daftar barang + eager loading kategori + pencarian/filter/pengurutan.
     */
    public function index(Request $request): View
    {
=======
     * Daftar barang + eager loading kategori + pencarian/filter/pengurutan/pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Item::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $search = $request->string('search')->trim()->value();
        $categoryId = $request->integer('category') ?: null;
        $status = $request->string('status')->value();
        $status = in_array($status, ['tersedia', 'dipinjam', 'rusak'], true) ? $status : null;
        $sort = array_key_exists($request->string('sort')->value(), self::SORTS) ? $request->string('sort')->value() : 'newest';

        $items = Item::query()
            ->with('category') // eager loading kategori
            ->withCount(['loans', 'loans as active_loans_count' => fn (Builder $q) => $q->where('status', 'dipinjam')])
            ->when($search, function (Builder $query, string $term) {
                $query->where(function (Builder $query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->when($categoryId, fn (Builder $query, int $id) => $query->where('category_id', $id))
            ->when($status, fn (Builder $query, string $value) => $query->where('status', $value))
            ->tap(fn (Builder $query) => $this->applySort($query, $sort))
<<<<<<< HEAD
            ->get();
=======
            ->paginate(15)
            ->withQueryString();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        return view('admin.items.index', [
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
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Item::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.items.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemRequest $request): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Item::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $data = $this->extractData($request);

        // Upload foto (opsional)
        $photo = $this->handlePhotoUpload($request, null);
        if ($photo !== null) {
            $data['photo'] = $photo;
        }

        Item::create($data);

        return redirect()->route('admin.items.index')->with('status', 'Barang berhasil ditambahkan.');
    }

    /**
     * Display the specified resource (eager loading kategori + relasi).
     */
    public function show(Item $item): View
    {
<<<<<<< HEAD
=======
        $this->authorize('view', $item);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.items.show', [
            'item' => $item->load('category')
                ->loadCount(['loans', 'loans as active_loans_count' => fn (Builder $q) => $q->where('status', 'dipinjam')])
                ->load(['loans' => fn ($q) => $q->with(['user', 'approver'])->latest()->take(10)]),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item): View
    {
<<<<<<< HEAD
=======
        $this->authorize('update', $item);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.items.edit', [
            'item' => $item,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('update', $item);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $data = $this->extractData($request);

        // Foto baru di-upload -> hapus lama + ganti. Tidak ada upload baru -> pertahankan lama (hapus kalau remove_photo).
        if ($request->hasFile('photo')) {
            $this->deletePhoto($item->photo);
            $data['photo'] = $this->handlePhotoUpload($request, $item);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($item->photo);
            $data['photo'] = null;
        }

        $item->update($data);

        return redirect()->route('admin.items.index')->with('status', 'Barang berhasil diperbarui.');
    }

    /**
<<<<<<< HEAD
     * Keluarkan barang dari katalog tanpa menghapus riwayat peminjaman.
     */
    public function destroy(Item $item): RedirectResponse
    {
        if ($item->status === 'dipinjam' || $this->hasUnfinishedLoans($item)) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih memiliki peminjaman yang belum selesai.');
        }

        $item->delete();
        $this->deletePhoto($item->photo);

        return redirect()->route('admin.items.index')
            ->with('status', 'Barang dihapus dari katalog. Riwayat peminjaman tetap disimpan.');
=======
     * Remove the specified resource from storage.
     * Tidak boleh dihapus jika barang masih dipinjam.
     */
    public function destroy(Item $item): RedirectResponse
    {
        $this->authorize('delete', $item);

        // Pembatasan penghapusan jika barang masih dipinjam.
        if ($this->isCurrentlyBorrowed($item)) {
            return back()->with('error', 'Barang masih dipinjam, tidak dapat dihapus.');
        }

        try {
            $this->deletePhoto($item->photo);
            $item->delete();
        } catch (QueryException $e) {
            // Fallback DB restrictOnDelete (mis. masih ada data peminjaman).
            return back()->with('error', 'Barang tidak dapat dihapus karena masih memiliki data peminjaman.');
        }

        return redirect()->route('admin.items.index')->with('status', 'Barang berhasil dihapus.');
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    /**
     * Data aman (tanpa 'photo' file; ditangani terpisah).
     *
     * @return array{category_id: int, code: string, name: string, owner_name: string, location: ?string, description: ?string, status: string}
     */
    private function extractData(ItemRequest $request): array
    {
        return [
            'category_id' => $request->integer('category_id'),
            'code' => $request->string('code')->value(),
            'name' => $request->string('name')->value(),
            'owner_name' => $request->string('owner_name')->value(),
            'location' => $request->string('location')->value() ?: null,
            'description' => $request->string('description')->value() ?: null,
            'status' => $request->string('status')->value(),
        ];
    }

    /**
     * Upload foto ke disk public, kembalikan URL.
     */
    private function handlePhotoUpload(Request $request, ?Item $item): ?string
    {
        if (! $request->hasFile('photo')) {
            return null;
        }

        $path = $request->file('photo')->store('items', self::DISK);

        if ($path === false) {
            return $item?->photo;
        }

        return Storage::disk(self::DISK)->url($path);
    }

    /**
     * Hapus file foto dari storage kalau ada.
     */
    private function deletePhoto(?string $url): void
    {
        if (! $url) {
            return;
        }

        // url seperti /storage/items/xxx.png atau storage/items/xxx.png
        $path = ltrim((string) parse_url($url, PHP_URL_PATH), '/');
        $path = preg_replace('#^storage/#', '', $path) ?? $path;

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    /**
<<<<<<< HEAD
     * Pengajuan masih berjalan atau barang belum dikembalikan?
     */
    private function hasUnfinishedLoans(Item $item): bool
    {
        return $item->loans()->whereIn('status', ['menunggu', 'dipinjam'])->exists();
=======
     * Barang sedang dipinjam? (status barang + loan aktif 'dipinjam')
     */
    private function isCurrentlyBorrowed(Item $item): bool
    {
        return $item->status === 'dipinjam'
            || $item->loans()->where('status', 'dipinjam')->exists();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
    }

    /**
     * Pengurutan aman (allowlist).
     */
    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'newest' => $query->orderByDesc('created_at')->orderByDesc('id'),
            'oldest' => $query->orderBy('created_at')->orderBy('id'),
            'name_asc' => $query->orderBy('name'),
            'name_desc' => $query->orderByDesc('name'),
            'code_asc' => $query->orderBy('code'),
            'code_desc' => $query->orderByDesc('code'),
            'status' => $query->orderBy('status')->orderBy('name'),
            default => $query->orderByDesc('created_at'),
        };
    }
}
