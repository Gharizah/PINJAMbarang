<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
<<<<<<< HEAD
 * Data master kategori. Hanya admin melalui middleware 'admin'.
=======
 * Data master kategori. Hanya admin (middleware 'admin' + CategoryPolicy).
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
 */
class CategoryController extends Controller
{
    /**
<<<<<<< HEAD
     * Daftar kategori + pencarian.
     */
    public function index(Request $request): View
    {
=======
     * Daftar kategori + pencarian + pagination.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Category::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $search = $request->string('search')->trim()->value();

        $categories = Category::query()
            ->withCount('items')
            ->when($search, function (Builder $query, string $term) {
                $query->where(function (Builder $query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('slug', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%");
                });
            })
            ->orderBy('name')
<<<<<<< HEAD
            ->get();
=======
            ->paginate(15)
            ->withQueryString();
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

        return view('admin.categories.index', [
            'categories' => $categories,
            'search' => $search,
        ]);
    }

    /**
     * Detail kategori.
     */
    public function show(Category $category): View
    {
<<<<<<< HEAD
=======
        $this->authorize('view', $category);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.categories.show', [
            'category' => $category->loadCount('items')->load(['items' => fn ($q) => $q->latest()->take(10)]),
        ]);
    }

    /**
     * Form tambah.
     */
    public function create(): View
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Category::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.categories.create');
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('create', Category::class);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        Category::create($this->validateCategory($request));

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Form ubah.
     */
    public function edit(Category $category): View
    {
<<<<<<< HEAD
=======
        $this->authorize('update', $category);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        return view('admin.categories.edit', ['category' => $category]);
    }

    /**
     * Update kategori.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
<<<<<<< HEAD
=======
        $this->authorize('update', $category);

>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
        $category->update($this->validateCategory($request, $category));

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori. Tidak bisa dihapus kalau masih dipakai barang.
     */
    public function destroy(Category $category): RedirectResponse
    {
<<<<<<< HEAD
        // Guard aplikasi + restrictOnDelete DB. Kategori yang dipakai barang tidak boleh dihapus.
        if ($category->items()->withTrashed()->exists()) {
=======
        $this->authorize('delete', $category);

        // Guard aplikasi + restrictOnDelete DB. Kategori yang dipakai barang tidak boleh dihapus.
        if ($category->items()->exists()) {
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh barang.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    /**
     * Validasi. slug unik; kalau kosong dibuat otomatis dari nama.
     *
     * @return array{name: string, slug: string, description: ?string}
     */
    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('categories', 'name')->ignore($category?->id),
            ],
            'slug' => [
                'nullable', 'string', 'max:50',
                Rule::unique('categories', 'slug')->ignore($category?->id),
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', // slug aman
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'slug.unique' => 'Slug sudah digunakan.',
            'slug.regex' => 'Slug hanya boleh huruf kecil, angka, dan tanda hubung.',
            'name.max' => 'Nama kategori maksimal 50 karakter.',
        ]);

        $slug = trim((string) ($data['slug'] ?? ''));
        $slug = $slug !== '' ? Str::slug($slug) : Str::slug($data['name']);

        // Pastikan slug hasil normalisasi tetap unik.
        $slug = $this->uniqueSlug($slug, $category?->id);

        return [
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
        ];
    }

    /**
     * Buat slug unik.
     */
    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = $slug !== '' ? $slug : 'kategori';
        $candidate = $base;
        $i = 1;

        while (Category::query()->where('slug', $candidate)->when($ignoreId, fn ($q, $id) => $q->whereKeyNot($id))->exists()) {
            $candidate = $base.'-'.$i;
            $i++;
        }

        return $candidate;
    }
}
