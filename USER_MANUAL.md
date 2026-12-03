# Panduan Pengguna PINJAMbarang

Panduan ini menjelaskan cara menggunakan aplikasi PINJAMbarang untuk mengajukan peminjaman barang dan mengelola inventaris.

## 1. Masuk dan membuat akun

1. Buka alamat aplikasi yang diberikan oleh pengelola.
2. Jika belum memiliki akun, pilih **Daftar** pada halaman masuk.
3. Isi username, nama, email, tipe pengguna (Siswa atau Guru), dan password beserta konfirmasinya. Telepon, rombel, dan NIS dapat diisi bila diperlukan.
4. Pilih **Daftar**. Akun baru masuk sebagai pengguna biasa.
5. Untuk akun yang sudah terdaftar, isi username dan password lalu pilih **Masuk**.

Setelah masuk, gunakan menu di sisi halaman untuk berpindah fitur. Pilih **Logout** setelah selesai menggunakan aplikasi.

## 2. Panduan pengguna

### Melihat katalog

1. Buka **Katalog Barang**.
2. Cari barang menggunakan nama atau kode, dan gunakan filter kategori, status, serta pengurutan bila tersedia.
3. Buka barang untuk melihat informasi dan statusnya.
4. Hanya barang berstatus **tersedia** yang dapat diajukan untuk dipinjam.

### Mengajukan peminjaman

1. Pilih **Ajukan Peminjaman** dari Dashboard atau halaman Peminjaman. Pengajuan juga dapat dimulai dari katalog barang.
2. Pilih barang berstatus tersedia.
3. Periksa nama peminjam, isi tujuan peminjaman, tanggal pinjam dan tanggal kembali, serta catatan jika perlu.
4. Centang pernyataan tanggung jawab atas barang dan pilih **Ajukan Peminjaman**.
5. Catat kode peminjaman yang ditampilkan. Pengajuan berstatus **menunggu** sampai ditinjau admin.

### Memantau dan membatalkan pengajuan

1. Buka menu **Peminjaman** untuk melihat daftar pengajuan milik Anda.
2. Pilih **Lihat** untuk membuka rincian dan status.
3. Pengajuan berstatus **menunggu** dapat dibatalkan melalui tombol **Batalkan**. Pengajuan yang sudah diproses tidak dapat dibatalkan dari menu ini.

Arti status peminjaman:

- **Menunggu**: menanti keputusan admin.
- **Dipinjam**: disetujui dan barang tercatat sedang dipinjam.
- **Selesai**: pengembalian telah diproses admin.
- **Ditolak**: pengajuan tidak disetujui.

<<<<<<< HEAD
### Profil

- Buka **Profil** untuk memperbarui nama, email, telepon, rombel, atau NIS, lalu pilih **Simpan Perubahan**. Username dan role ditampilkan sebagai informasi akun.
=======
### Profil dan pengumuman

- Buka **Profil** untuk memperbarui nama, email, telepon, rombel, atau NIS, lalu pilih **Simpan Perubahan**. Username dan role ditampilkan sebagai informasi akun.
- Buka **Pengumuman** untuk membaca informasi terbaru dari pengelola.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036

## 3. Panduan admin

Menu administrasi hanya tersedia untuk akun yang diberi role admin. Akun yang didaftarkan dari halaman Daftar dibuat sebagai pengguna biasa; minta pengelola sistem memberikan akses admin bila diperlukan.

### Dashboard admin

Menu **Dashboard** menampilkan ringkasan jumlah pengguna, kategori, barang, dan peminjaman menurut status, serta pengajuan terbaru.

### Mengelola barang dan kategori

<<<<<<< HEAD
- Di **Barang**, admin dapat menambah, melihat, mengubah, mencari, memfilter, mengurutkan, dan menghapus barang dari katalog. Barang dengan peminjaman aktif atau pengajuan yang masih menunggu tidak dapat dihapus. Riwayat peminjaman barang yang dihapus tetap disimpan.
=======
- Di **Barang**, admin dapat menambah, melihat, mengubah, mencari, memfilter, mengurutkan, dan menghapus data barang. Lengkapi kode, nama, kategori, status, dan informasi lain yang diminta pada formulir.
>>>>>>> b627ade3706947cba95ec001c7d35cd71ec90036
- Status barang yang digunakan aplikasi adalah **tersedia**, **dipinjam**, dan **rusak**.
- Di **Pengaturan Kategori**, admin dapat menambah, melihat, mengubah, mencari, dan menghapus kategori. Kategori yang masih dipakai barang tidak dapat dihapus.
- Periksa kembali data sebelum menyimpan atau menghapus.

### Meninjau peminjaman dan memproses pengembalian

1. Buka menu **Peminjaman**.
2. Gunakan pencarian atau filter status untuk menemukan pengajuan.
3. Untuk pengajuan **menunggu**, pilih **Setujui** atau **Tolak**.
4. Jika disetujui, status peminjaman dan barang berubah menjadi **dipinjam**.
5. Saat barang sudah diterima kembali dan kondisinya telah diperiksa, pilih **Proses Pengembalian** pada peminjaman berstatus **dipinjam**. Aplikasi menandai peminjaman **selesai** dan barang kembali **tersedia**.

### Laporan peminjaman

1. Buka halaman laporan dari bagian **Peminjaman** (tautan laporan tersedia di halaman administrasi peminjaman).
2. Atur status, rentang tanggal pinjam, kategori barang, atau kata pencarian bila diperlukan.
3. Pilih **Terapkan** untuk melihat hasil. Pilih **Reset** untuk menghapus filter.
4. Pilih **Ekspor Excel** atau **Ekspor PDF** untuk mengunduh laporan. Filter yang sedang digunakan ikut diterapkan pada hasil ekspor.

### Mengelola pengguna

Menu **Pengguna** menampilkan akun, tipe, role, jumlah peminjaman, dan status aktif. Admin dapat menghapus akun lain yang tidak memiliki riwayat peminjaman. Akun sendiri tidak dapat dihapus dari halaman ini.

## 4. Jika ada kendala

- Jika barang tidak dapat dipilih, periksa apakah statusnya **tersedia**.
- Jika pengajuan belum disetujui, cek statusnya di **Peminjaman** atau hubungi admin/pengelola.
- Jika data tidak tersimpan, periksa kolom wajib dan pesan validasi yang muncul pada formulir.
- Jika menu admin tidak terlihat, akun Anda kemungkinan belum memiliki role admin.

Untuk bantuan lebih lanjut, hubungi pengelola aplikasi.
