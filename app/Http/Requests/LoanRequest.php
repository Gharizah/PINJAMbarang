<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
<<<<<<< HEAD
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;
=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

class LoanRequest extends FormRequest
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
        return [
            'item_id' => ['required', 'integer', 'exists:items,id'],
            // nama peminjam (kalau kosong, fallback ke nama user; form meminta diisi)
            'borrower_name' => ['nullable', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:1000'],
            'borrow_date' => ['required', 'date', 'after_or_equal:today'],
<<<<<<< HEAD
            'borrow_time' => ['required', 'date_format:H:i'],
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
            'return_time' => ['required', 'date_format:H:i'],
=======
            'return_date' => ['required', 'date', 'after_or_equal:borrow_date'],
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
            'notes' => ['nullable', 'string', 'max:1000'],
            // loans.responsibility NOT NULL tanpa default di schema
            'responsibility' => ['required', 'boolean'],
        ];
    }
<<<<<<< HEAD

    /**
     * Ensure the return time follows the borrowing time when both dates are the same.
     *
     * @return array<int, \Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $borrowedAt = Carbon::parse($this->input('borrow_date').' '.$this->input('borrow_time'));
                $returnedAt = Carbon::parse($this->input('return_date').' '.$this->input('return_time'));

                if ($returnedAt->lessThanOrEqualTo($borrowedAt)) {
                    $validator->errors()->add('return_time', 'Waktu kembali harus setelah waktu pinjam.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'borrow_time.required' => 'Jam pinjam wajib diisi.',
            'borrow_time.date_format' => 'Jam pinjam harus menggunakan format jam dan menit.',
            'return_time.required' => 'Jam kembali wajib diisi.',
            'return_time.date_format' => 'Jam kembali harus menggunakan format jam dan menit.',
        ];
    }
=======
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
}
