<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $announcements = [
            ['title' => 'Peminjaman Barang Semester Ganjil', 'content' => 'Barang dapat dipinjam maksimal 7 hari. Kembalikan dalam kondisi baik.', 'status' => 'aktif'],
            ['title' => 'Inventarisasi Barang', 'content' => 'Kegiatan inventarisasi akan dilaksanakan pekan depan.', 'status' => 'aktif'],
            ['title' => 'Peminjaman Proyektor', 'content' => 'Peminjaman proyektor memerlukan persetujuan admin.', 'status' => 'aktif'],
            ['title' => 'Pengumuman Lama', 'content' => 'Pengumuman ini sudah diarsipkan.', 'status' => 'arsip'],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create($announcement);
        }

        // Tambahan dummy.
        Announcement::factory()->count(2)->create();
    }
}
