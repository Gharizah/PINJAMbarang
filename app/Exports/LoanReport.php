<?php

namespace App\Exports;

use App\Models\Loan;
use Carbon\CarbonInterface;

class LoanReport
{
    /**
     * Kolom laporan (identik web + Excel + PDF).
     *
     * @return array<int, string>
     */
    public static function headings(): array
    {
        return [
            'Kode Peminjaman',
            'Nama Peminjam',
            'Nama Barang',
            'Kategori',
            'Tanggal Peminjaman',
            'Rencana Tanggal Pengembalian',
            'Tanggal Pengembalian Aktual',
            'Tujuan Peminjaman',
            'Status',
            'Nama Approver',
        ];
    }

    /**
     * Map satu Loan (eager loaded) ke baris laporan.
     *
     * @return array<string, mixed>
     */
    public static function mapRow(Loan $loan): array
    {
        return [
            'kode_peminjaman' => $loan->loan_code,
            'nama_peminjam' => $loan->borrower_name,
            'nama_barang' => $loan->item?->name,
            'kategori' => $loan->item?->category?->name,
            'tanggal_peminjaman' => self::date($loan->borrow_date),
            'rencana_tanggal_pengembalian' => self::date($loan->return_date),
            'tanggal_pengembalian_aktual' => $loan->returned_at ? $loan->returned_at->format('Y-m-d H:i') : null,
            'tujuan_peminjaman' => $loan->purpose,
            'status' => $loan->status,
            'nama_approver' => $loan->approver?->name,
        ];
    }

    private static function date(?CarbonInterface $date): ?string
    {
        return $date?->format('Y-m-d');
    }
}
