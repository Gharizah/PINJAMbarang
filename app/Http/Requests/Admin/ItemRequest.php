<?php

namespace App\Http\Requests\Admin;

use App\Models\Item;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var Item|null $item */
        $item = $this->route('item');

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'code' => ['required', 'string', 'max:30', Rule::unique('items', 'code')->ignore($item?->id)],
            'name' => ['required', 'string', 'max:120'],
            'owner_name' => ['required', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['tersedia', 'dipinjam', 'rusak'])],
            // Foto: upload gambar. Tidak di-set = pertahankan foto lama (saat update).
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp,svg', 'max:2048', 'dimensions:max_width=8000,max_height=8000'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Pesan validasi custom.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'code.required' => 'Kode barang wajib diisi.',
            'code.unique' => 'Kode barang sudah digunakan.',
            'name.required' => 'Nama barang wajib diisi.',
            'owner_name.required' => 'Pemilik barang wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus tersedia, dipinjam, atau rusak.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Gambar harus format jpg, jpeg, png, gif, webp, atau svg.',
            'photo.max' => 'Ukuran gambar maksimal 2 MB.',
            'photo.dimensions' => 'Dimensi gambar terlalu besar.',
        ];
    }
}
