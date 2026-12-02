@php
    $categoryOptions = $categories->mapWithKeys(fn ($c) => [$c->id => $c->name])->toArray();
@endphp

<x-select name="category_id" label="Kategori" :options="$categoryOptions" :value="$item?->category_id" required />
<x-input name="code" label="Kode" :value="$item?->code" required maxlength="30" />
<x-input name="name" label="Nama" :value="$item?->name" required maxlength="120" />
<x-input name="owner_name" label="Pemilik" :value="$item?->owner_name" required maxlength="100" />
<x-input name="location" label="Lokasi" :value="$item?->location" maxlength="100" />
<x-textarea name="description" label="Deskripsi" :value="$item?->description" />
<x-select name="status" label="Status" :value="$item?->status ?? 'tersedia'" :options="['tersedia' => 'Tersedia', 'dipinjam' => 'Dipinjam', 'rusak' => 'Rusak']" required />

{{-- Foto barang (upload gambar, validasi) --}}
<div class="mb-4">
    <x-label name="photo">Foto barang</x-label>

    @if ($item?->photo)
        <div class="mb-2 flex items-center gap-3">
            <img src="{{ $item->photo }}" alt="{{ $item->name }}" class="w-20 h-20 rounded-lg object-cover border border-app-border" onerror="this.style.display='none'">
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remove_photo" value="1" class="rounded border-app-border">
                Hapus foto
            </label>
        </div>
    @endif

    <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp,image/svg+xml"
        class="form-input @error('photo') border-red-500 ring-1 ring-red-500 @enderror">
    <p class="form-hint">JPG, PNG, GIF, WebP, atau SVG. Maks 2 MB. Kosongkan untuk {{ $item ? 'mempertahankan foto' : 'tidak memakai foto' }}.</p>
    @error('photo')<p class="form-error">{{ $message }}</p>@enderror
</div>
