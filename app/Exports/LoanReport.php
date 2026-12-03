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
            'Tanggal dan Jam Peminjaman',
            'Rencana Tanggal dan Jam Pengembalian',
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
            'tanggal_peminjaman' => self::dateTime($loan->borrow_date, $loan->borrow_time),
            'rencana_tanggal_pengembalian' => self::dateTime($loan->return_date, $loan->return_time),
            'tanggal_pengembalian_aktual' => $loan->returned_at ? $loan->returned_at->format('Y-m-d H:i') : null,
            'tujuan_peminjaman' => $loan->purpose,
            'status' => $loan->status,
            'nama_approver' => $loan->approver?->name,
        ];
    }

    private static function dateTime(?CarbonInterface $date, ?string $time): ?string
    {
        if ($date === null) {
            return null;
        }

        return $date->format('Y-m-d').($time ? ' '.substr($time, 0, 5) : '');
    }
}
