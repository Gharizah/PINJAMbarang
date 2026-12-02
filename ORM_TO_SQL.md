# ORM Eloquent → Query Builder / Raw SQL — PINJAMbarang

Dokumentasi pemetaan proses **Eloquent ORM** ke **Query Builder** dan **SQL mentah (raw SQL)**.
Semua query memakai **binding parameter** (`?` atau named) agar **aman dari SQL injection**.
SQL di bawah adalah output **`$query->toSql()`** / log query Laravel (driver **MySQL 8**, koneksi `mysql`).

> **Catatan template.** Permintaan menyebut *"Susun dokumentasi sesuai template di soal SAS"* dengan tautan Google Docs
> (`https://docs.google.com/document/d/1HN1YGv6AnQw6Z8bTVGA2OFyEczKzpg90/edit`). Halaman itu **tidak dapat diakses**
> (**HTTP 401**, perlu login Google, dan saya tidak bisa membaca gambar), jadi saya menyusun **setiap proses dengan
> field yang diminta**: *ORM Eloquent awal, SQL mentah hasilnya, parameter query, fungsi proses tersebut, alasan
> penggunaan query tersebut*. Sesuaikan penataan ulang ke template resmi SAS bila Anda tempelkan/berikan isinya.
>
> **Penting tentang Eloquent `with()`:** Laravel `with()` adalah **eager loading**, **bukan SQL JOIN**. `Model::with(...)->get()`
> mengeluarkan **beberapa SELECT terpisah**: query utama + `SELECT ... WHERE id IN (...)` per relasi. Kalau butuh **satu
> SQL JOIN**, pakai **Query Builder `join()`** atau raw SQL. Versi JOIN disertakan sebagai alternatif setara.
>
> **`whereIntegerInRaw`.** untuk eager loading, Laravel memakai `whereIntegerInRaw`: id integer disisipkan langsung
> (sudah di-cast `(int)`, aman dari injeksi). Nilai string/teks selalu lewat **binding `?`**.

---

## Ringkasan pemetaan

| # | Proses | Fungsi di aplikasi | ORM Eloquent awal | Query Builder / raw SQL |
|---|---|---|---|---|
| 1 | Daftar peminjaman beserta user & barang | `LoanController@index`, `Admin\LoanController@index`, `DashboardController`, `Loan::with(...)` | `Loan::with(['user','item'])->latest()->get()` | eager loading (multi-SELECT `WHERE id IN`) **atau** `join('users')->join('items')` |
| 2 | Pencarian peminjaman berdasarkan status | `Admin\LoanController@index`, `LoanReportController::applyFilters` | `->where('status', $status)` | `where('status','=', ?)` / `WHERE status = ?` `[status]` |
| 3 | Filter peminjaman rentang tanggal | `LoanReportController::applyFilters` (`from`/`to`) | `->whereDate('borrow_date','>=',$from)->whereDate('borrow_date','<=',$to)` | `WHERE date(borrow_date) >= ? AND date(borrow_date) <= ?` `[from,to]` |
| 4 | Laporan peminjaman berdasarkan status | `LoanReportController@index/exportExcel/exportPdf`, `LoanReport::mapRow` | `Loan::with(['user','item.category','approver'])->where('status',$s)->latest()->get()` | `WHERE status = ?` + eager / `join`, 10 kolom |
| 5 | Jumlah barang berdasarkan status | `AdminDashboardController` (`itemCounts`) | `selectRaw('COUNT(*)... SUM(CASE WHEN status=...')` | `COUNT(*)`+`SUM(CASE...)` atau `GROUP BY status` `COUNT(*)` |
| 6 | Daftar barang beserta kategorinya | `CatalogController@index`, `Admin\ItemController@index`, `Item::with('category')` | `Item::with('category')->get()` | eager `WHERE categories.id IN` **atau** `join('categories')` |

---

## 1. Daftar peminjaman beserta user dan barang

**Fungsi proses tersebut.** Menampilkan daftar peminjaman (`loans`) lengkap dengan peminjam (`users`) dan barang yang
dipinjam (`items`), diurutkan terbaru. Dipakai di `LoanController@index` (user hanya milik sendiri `$user->loans()`),
`Admin\LoanController@index`, dashboard. Termasuk **eager loading** agar tidak N+1.

### ORM Eloquent awal
```php
use App\Models\Loan;

// user hanya miliknya:
$loans = $request->user()->loans()
    ->with(['item.category', 'approver'])      // eager loading
    ->latest()
    ->paginate(15);

// admin semua:
$loans = Loan::query()
    ->with(['user', 'item.category', 'approver']) // Loan belongsTo User + Item
    ->latest()
    ->paginate(15);
```

### Query Builder (eager loading dibangun manual / single JOIN)
```php
use Illuminate\Support\Facades\DB;

// Single JOIN (1 query). Ganti user_id scope sesuai kebutuhan.
$loans = DB::table('loans')
    ->join('users', 'users.id', '=', 'loans.user_id')
    ->join('items', 'items.id', '=', 'loans.item_id')
    ->select('loans.*', 'users.name as user_name', 'users.username', 'items.name as item_name', 'items.code as item_code')
    ->orderByDesc('loans.created_at')
    ->paginate(15);

// user hanya miliknya (bound):
$loans = DB::table('loans')->where('loans.user_id', '=', $userId) /* ...join... */->orderByDesc('loans.created_at')->get();
```

### Raw SQL + binding parameter
```php
// (a) Eloquent `with` -> eager loading = SELECT terpisah (toSql()):
SELECT * FROM `loans` ORDER BY `created_at` DESC;                                   -- []
SELECT * FROM `users` WHERE `users`.`id` IN (2, 6, 10);                            -- integer id (whereIntegerInRaw)
SELECT * FROM `items` WHERE `items`.`id` IN (1, 2, 13, 14, 15, 23);               -- integer id

// (b) single JOIN raw:
DB::select(
    'SELECT loans.*, users.name AS user_name, users.username,
            items.name AS item_name, items.code AS item_code
     FROM loans
     INNER JOIN users ON users.id = loans.user_id
     INNER JOIN items ON items.id = loans.item_id
     ORDER BY loans.created_at DESC'
);
// user scope:
DB::select('... WHERE loans.user_id = ? ORDER BY loans.created_at DESC', [$userId]);
```

### SQL mentah hasilnya (`toSql()` / query log)
```sql
-- eager (with)
select * from `loans` order by `created_at` desc;
select * from `users` where `users`.`id` in (2, 6, 10);
select * from `items` where `items`.`id` in (1, 2, 13, 14, 15, 23);

-- Query Builder single JOIN
select `loans`.*, `users`.`name` as `user_name`, `users`.`username`,
       `items`.`name` as `item_name`, `items`.`code` as `item_code`
from `loans`
inner join `users` on `users`.`id` = `loans`.`user_id`
inner join `items` on `items`.`id` = `loans`.`item_id`
order by `loans`.`created_at` desc;
```

### Parameter query (bindings)
- Eloquent `with`: base query `[]`; eager `WHERE id IN (...)` integer ids (**whereIntegerInRaw**, cast `(int)`, aman). 
- `where('user_id', $userId)` → `where `loans`.`user_id` = ?`, `[$userId]`. 
- JOIN versi: `[]` (tanpa nilai user input). 
- **Scope user**: `loans.user_id = ?` `[$userId]`. **Semua nilai berparameter.**

### Alasan penggunaan query tersebut
Menghindari **N+1 problem**. Eloquent `with()` = **eager loading** (N+1 query konstan, `WHERE id IN`), bukan JOIN. 
Untuk **satu query + JOIN** (laporan/agregasi), **Query Builder `join`**/raw lebih ringan. **Semua binding `?`.**

---

## 2. Pencarian peminjaman berdasarkan status

**Fungsi proses tersebut.** Menyaring peminjaman (`loans`) berdasarkan `status`
(`menunggu`/`dipinjam`/`selesai`/`ditolak`). `Admin\LoanController@index` (`?status=`), `LoanReportController::applyFilters`,
filter `Loan::scopeStatus`, `Loan::where('status', ...)`. Nilai `status` di-**allowlist** lalu di-binding.

### ORM Eloquent awal
```php
use App\Models\Loan;

// allowlist status (aman) lalu bound:
$status = in_array($request->string('status')->value(), ['menunggu','dipinjam','selesai','ditolak'], true)
    ? $request->string('status')->value() : null;

$loans = Loan::query()
    ->when($status, fn ($q, string $s) => $q->where('status', $s))  // belongsTo user/item...
    ->latest()
    ->get();

// atau scope:
$loans = Loan::query()->status($status)->get();                     // #[Scope] protected function status(...)
```

### Query Builder
```php
use Illuminate\Support\Facades\DB;

$loans = DB::table('loans')
    ->when($status, fn ($q, string $s) => $q->where('status', '=', $s))
    ->orderByDesc('created_at')
    ->get();
```

### Raw SQL + binding parameter
```php
// DB::select dengan binding '?' (AMAN SQL injection):
$rows = DB::select('SELECT * FROM loans WHERE status = ? ORDER BY created_at DESC', [$status]);
```
```sql
select * from `loans` where `status` = ? order by `created_at` desc;
-- bindings: ["dipinjam"]
```

### SQL mentah hasilnya (`toSql()`)
```sql
select * from `loans` where `status` = ? order by `created_at` desc;
-- (tanpa filter status) select * from `loans` order by `created_at` desc;
```

### Parameter query (bindings)
- `status` → placeholder `?`, value `["dipinjam"]`. **Tidak digabung string.** 
- `status` di-**allowlist** (`menunggu/dipinjam/selesai/ditolak`) sebelum query. `when($status, ...)`. 
- `NULL`/invalid → filter dilewati (`when`), tidak menghasilkan `WHERE status = ''`. 

### Alasan penggunaan query tersebut
Filter opsional aman, **prepared statement + binding** mencegah **SQL injection**; `allowlist` enum; `when()` menjaga
query tetap valid. Scope `Loan::scopeStatus` reusable. 

---

## 3. Filter peminjaman berdasarkan rentang tanggal

**Fungsi proses tersebut.** Menyaring peminjaman berdasarkan **rentang tanggal**. `LoanReportController::applyFilters`
`from`/`to`. Pada laporan peminjaman di sini difilter kolom `borrow_date` (`tanggal peminjaman`). `whereDate` membandingkan
hanya bagian **tanggal** (abaikan jam).

### ORM Eloquent awal
```php
use App\Models\Loan;

$loans = Loan::query()
    ->when($from, fn ($q, string $from) => $q->whereDate('borrow_date', '>=', $from))
    ->when($to,   fn ($q, string $to)   => $q->whereDate('borrow_date', '<=', $to))
    ->get();
```

### Query Builder
```php
use Illuminate\Support\Facades\DB;

$loans = DB::table('loans')
    ->when($from, fn ($q, string $from) => $q->whereDate('borrow_date', '>=', $from))
    ->when($to,   fn ($q, string $to)   => $q->whereDate('borrow_date', '<=', $to))
    ->get();
```

### Raw SQL + binding parameter
```php
$rows = DB::select(
    'SELECT * FROM loans
     WHERE date(borrow_date) >= ? AND date(borrow_date) <= ?
     ORDER BY borrow_date DESC',
    [$from, $to]
);
```
```sql
select * from `loans` where date(`borrow_date`) >= ? and date(`borrow_date`) <= ?;
-- bindings: ["2026-01-01","2026-12-31"]
```
(Hanya `from`, hanya `to`, atau keduanya; kosong → bagian `WHERE` dilewati. MySQL `date()`, SQLite `date()`, Postgres `::date`.)

### SQL mentah hasilnya (`toSql()`)
```sql
select * from `loans` where date(`borrow_date`) >= ? and date(`borrow_date`) <= ?;
```

### Parameter query (bindings)
- `from` → `?`, `to` → `?`, value `["2026-01-01","2026-12-31"]`. **`whereDate` bound.** 
- `from`/`to` nullable → `when`. Validasi `date`. 

### Alasan penggunaan query tersebut
Periode rentang reusable; **`whereDate`** membandingkan tanggal tanpa jam; **binding** aman; **`when`** opsional. 

---

## 4. Laporan peminjaman berdasarkan status

**Fungsi proses tersebut.** Laporan peminjaman (halaman web + **ekspor Excel/PDF**) disaring `status`, + kategori barang,
+ rentang tanggal, + pencarian, **filter identik web↔ekspor**. `LoanReportController@index/exportExcel/exportPdf`,
`applyFilters()`, `LoanReport::mapRow`, `LoanReportExport`, `admin.loans.report*`. 10 kolom.

### ORM Eloquent awal
```php
use App\Models\Loan;

$loans = Loan::query()
    ->with(['user', 'item.category', 'approver'])   // eager: peminjam, barang+kategori, approver
    ->when($filters['status'],   fn ($q, string $s) => $q->where('status', $s))
    ->when($filters['from'],     fn ($q, string $f) => $q->whereDate('borrow_date', '>=', $f))
    ->when($filters['to'],       fn ($q, string $t) => $q->whereDate('borrow_date', '<=', $t))
    ->when($filters['category'], fn ($q, int $c)    => $q->whereHas('item', fn ($i) => $i->where('category_id', $c)))
    ->latest()
    ->get();

// mapping 10 kolom (App\Exports\LoanReport::mapRow)
```
`whereHas` (kategori) memakai **`EXISTS`**, bukan JOIN. 

### Query Builder
```php
use Illuminate\Support\Facades\DB;

$loans = DB::table('loans')
    ->join('users', 'users.id', '=', 'loans.user_id')
    ->join('items', 'items.id', '=', 'loans.item_id')
    ->leftJoin('categories', 'categories.id', '=', 'items.category_id')
    ->leftJoin('users as approver', 'approver.id', '=', 'loans.approved_by')
    ->when($filters['status'], fn ($q, $s) => $q->where('loans.status', '=', $s))
    ->when($filters['from'],   fn ($q, $f) => $q->whereDate('loans.borrow_date', '>=', $f))
    ->when($filters['to'],     fn ($q, $t) => $q->whereDate('loans.borrow_date', '<=', $t))
    ->when($filters['category'], fn ($q, $c) => $q->where('items.category_id', '=', $c))
    ->select('loans.loan_code', 'loans.borrower_name', 'items.name as nama_barang', 'categories.name as kategori',
             'loans.borrow_date', 'loans.return_date', 'loans.returned_at', 'loans.purpose', 'loans.status',
             'approver.name as nama_approver')
    ->orderByDesc('loans.created_at')
    ->get();
```

### Raw SQL + binding parameter
```sql
SELECT loans.loan_code, loans.borrower_name, items.name AS nama_barang, categories.name AS kategori,
       loans.borrow_date, loans.return_date, loans.returned_at, loans.purpose, loans.status,
       approver.name AS nama_approver
FROM loans
JOIN users ON users.id = loans.user_id
JOIN items ON items.id = loans.item_id
LEFT JOIN categories ON categories.id = items.category_id
LEFT JOIN users AS approver ON approver.id = loans.approved_by
WHERE loans.status = ?
ORDER BY loans.created_at DESC;
-- bindings: ["menunggu"]  (+ date(kategori)... bound di filter)
```
```php
DB::select('... WHERE loans.status = ? ...', [$status]);
```

### SQL mentah hasilnya
- ORM eager: `select * from `loans` where `status` = ? order by `created_at` desc;` `["dipinjam"]` + eager `WHERE id IN`, + `categories`, + `approver`, + (kategori filter `where exists (select ... where category_id = ?)`). 
- `whereHas('item', ...)`: `where exists (select * from `items` where `loans`.`item_id` = `items`.`id` and `items`.`category_id` = ?)`. 

### Parameter query (bindings)
- `status` `?` `["dipinjam"]`, `from`/`to` `?`, kategori `?`, pencarian `?` (LIKE `%term%`, bound). 
- **Semua value bound; tidak digabung string.** 

### Laporan minimal (10 kolom `LoanReport::headings`)
`kode_peminjaman`, `nama_peminjam`, `nama_barang`, `kategori`, `tanggal_peminjaman`, `rencana_tanggal_pengembalian`,
`tanggal_pengembalian_aktual`, `tujuan_peminjaman`, `status`, `nama_approver`. Ekspor **Maatwebsite Excel** + **DomPDF**
memakai **query yang sama** (`applyFilters`) → **hasil sama dengan web**. 

### Alasan penggunaan query tersebut
Satu sumber `applyFilters` agar **web = ekspor**; eager/`join` anti-N+1; `EXISTS` kategori; **binding**; `leftJoin` agar
kategori/approver kosong tidak menghilangkan baris. 

---

## 5. Jumlah barang berdasarkan status

**Fungsi proses tersebut.** Agregasi jumlah `items` per `status` (`tersedia`/`dipinjam`/`rusak`) + total. `AdminDashboardController`
(`itemCounts`), `selectRaw`, dashboard "Jumlah Barang / Barang Tersedia / Barang Dipinjam / Barang Rusak" + Chart.js.

### ORM Eloquent awal
```php
use App\Models\Item;

// (a) total + per status dalam 1 query (dipakai di app):
$counts = Item::query()
    ->selectRaw('COUNT(*) AS total')
    ->selectRaw("SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) AS tersedia")
    ->selectRaw("SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam")
    ->selectRaw("SUM(CASE WHEN status = 'rusak' THEN 1 ELSE 0 END) AS rusak")
    ->first();

// (b) per status berbasis query builder:
$perStatus = Item::query()->groupBy('status')->selectRaw('status, COUNT(*) AS total')->pluck('total', 'status');

// (c) hitung satu status:
$tersedia = Item::where('status', 'tersedia')->count();
```

### Query Builder
```php
use Illuminate\Support\Facades\DB;

$counts = DB::table('items')->selectRaw('COUNT(*) AS total, ... SUM(CASE WHEN status=... ) ...')->first();
$perStatus = DB::table('items')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->get();
$tersedia = DB::table('items')->where('status', '=', 'tersedia')->count();
```

### Raw SQL + binding parameter
```sql
SELECT COUNT(*) AS total,
       SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) AS tersedia,
       SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam,
       SUM(CASE WHEN status = 'rusak' THEN 1 ELSE 0 END) AS rusak
FROM items;

SELECT status, COUNT(*) AS total FROM items GROUP BY status;

SELECT COUNT(*) AS total FROM items WHERE status = ?;   -- bindings: ["tersedia"]
```
```php
DB::select('SELECT COUNT(*) AS total FROM items WHERE status = ?', [$status]);
```
(`status` di-allowlist; pada versi agregat per status, nilai status dalam `CASE` di **kode**, **tidak** dari user.)

### SQL mentah hasilnya (`toSql()`)
```sql
select COUNT(*) AS total,
       SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) AS tersedia,
       SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) AS dipinjam,
       SUM(CASE WHEN status = 'rusak' THEN 1 ELSE 0 END) AS rusak
from `items`;

select `status`, COUNT(*) AS total from `items` group by `status`;
```

### Parameter query (bindings)
- Versi agregat `SUM(CASE...)`: `[]`. Nilai status **literal kode**, tidak dari user. 
- Versi `GROUP BY`: `[]`. 
- Versi `count(status=?)`: `?` `["tersedia"]`. 

### Alasan penggunaan query tersebut
Satu query agregasi efisien; `CASE` portable; `GROUP BY` ringkas; **binding**; `allowlist` status. 

---

## 6. Daftar barang beserta kategorinya

**Fungsi proses tersebut.** Menampilkan barang (`items`) beserta **kategori** (`categories`). `Item::with('category')`,
`CatalogController@index`, `Admin\ItemController@index`, `Item::belongsTo(Category)`. Eager loading anti-N+1. **Nama kategori**
`$item->category->name`. Filter kategori `where('category_id', $id)` / `whereHas`. 

### ORM Eloquent awal
```php
use App\Models\Item;

$items = Item::query()
    ->with('category')              // Item belongsTo Category; eager loading
    ->orderBy('name')
    ->paginate(12);

// filter kategori (bound):
$items = Item::query()->with('category')->where('category_id', $categoryId)->orderBy('name')->get();
// nama kategori: $item->category?->name
```

### Query Builder (single JOIN)
```php
use Illuminate\Support\Facades\DB;

$items = DB::table('items')
    ->join('categories', 'categories.id', '=', 'items.category_id')
    ->select('items.*', 'categories.name as category_name', 'categories.slug as category_slug')
    ->orderBy('items.name')
    ->paginate(12);
```

### Raw SQL + binding parameter
```sql
-- Eloquent with('category') -> eager 2 query:
SELECT * FROM `items` ORDER BY `name` ASC;
SELECT * FROM `categories` WHERE `categories`.`id` IN (1, 2, 3, 4, 5, 6, 7, 8);

-- single JOIN raw:
SELECT items.*, categories.name AS category_name, categories.slug AS category_slug
FROM items
JOIN categories ON categories.id = items.category_id
ORDER BY items.name ASC;

-- filter kategori (bound):
SELECT items.*, categories.name AS category_name
FROM items JOIN categories ON categories.id = items.category_id
WHERE items.category_id = ?
ORDER BY items.name ASC;   -- bindings: [categoryId]
```
```php
DB::select('... WHERE items.category_id = ? ORDER BY items.name ASC', [$categoryId]);
```

### SQL mentah hasilnya
```sql
select * from `items` order by `name` asc;
select * from `categories` where `categories`.`id` in (1, 2, 3, 4, 5, 6, 7, 8);
```

### Parameter query (bindings)
- `with('category')`: `[]` + eager `WHERE id IN` integer. 
- `category_id = ?` `[$categoryId]`. **`restrictOnDelete`.** 

### Alasan penggunaan query tersebut
Eager loading **anti-N+1**; `category` belongsTo; single `JOIN` opsional; **binding**; **kategori + `items_count`** dll. 

---

## Cara verifikasi (Laravel)

```php
// toSql + bindings:
$query->toSql();
$query->getBindings();

// log query yang dieksekusi:
DB::enableQueryLog();
// ... query ...
DB::getQueryLog();   // ['query'=>..., 'bindings'=>..., 'time'=>...]
```

---

## Kesimpulan keamanan SQL injection

- **Semua nilai user memakai binding `?`**, bukan interpolasi string. 
- `whereDate`, `where`, `whereHas`, `whereIntegerInRaw`, `GroupBy`... Laravel men-binding; eager id integer cast. 
- **allowlist** status/kategori/sort; `Rule::unique`, `exists`. 
- `SELECT raw`/`DB::select(..., bindings)` / `DB::statement` dengan `?`. 
- `migrate:fresh`, test, Pint. 
