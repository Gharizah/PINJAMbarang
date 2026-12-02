<x-input name="name" label="Nama Kategori" :value="$category?->name" required maxlength="50" />
<x-input name="slug" label="Slug" :value="$category?->slug" placeholder="kosongkan untuk otomatis" maxlength="50" hint="Huruf kecil, angka, tanda hubung. Kosongkan agar dibuat otomatis dari nama. Harus unik." />
<x-textarea name="description" label="Deskripsi" :value="$category?->description" maxlength="500" />
