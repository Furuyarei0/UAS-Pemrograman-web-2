# Dokumentasi Proses Pengerjaan

Semua catatan proses commit project ini disimpan dalam satu file. Bagian tahap berikutnya ditambahkan di sini setiap kali selesai.

## Commit 1: Struktur Awal

### Tujuan

Membuat project Laravel baru di folder terpisah, memastikan halaman bawaan Laravel berjalan, dan menyiapkan repository lokal dengan remote GitHub.

### Proses

1. Memastikan PHP 8.2.12, Composer 2.11.2, dan Git 2.55 tersedia.
2. Memastikan repository GitHub yang diberikan masih kosong.
3. Membuat project Laravel 12 di `uas-kasir-minimarket`. Laravel 12 dipilih karena PHP lokal 8.2 belum memenuhi syarat PHP 8.3 untuk Laravel 13.
4. Composer menolak versi Pint lama karena advisory keamanan; versi Pint yang telah diperbaiki membutuhkan PHP 8.3. Paket Pint yang hanya dipakai untuk pengembangan dihapus dari `require-dev`, lalu dependency Laravel berhasil dipasang.
5. Mengatur `SESSION_DRIVER=file` di `.env`, membuat application key, dan memastikan `.env` serta `/vendor` dikecualikan oleh `.gitignore`.
6. Menghapus atribut read-only pada `bootstrap/cache` agar Composer dan Laravel dapat menulis file cache.
7. Menjalankan server Laravel dan memastikan halaman bawaan memberi respons HTTP 200.
8. Menginisialisasi Git di folder project, mengatur branch `main`, dan menambahkan remote GitHub. Repository belum di-push.

### Hasil dan pemeriksaan

- Framework: Laravel 12.77.0.
- Folder project: `uas-kasir-minimarket`.
- Commit lokal: `154db02` — `init: inisialisasi struktur awal project laravel`.
- Tidak ada file aplikasi khusus yang ditulis pada tahap ini; scaffold Laravel dibuat oleh Composer.

### Perintah Git

```powershell
cd .\uas-kasir-minimarket
git init
git branch -M main
git remote add origin https://github.com/Furuyarei0/UAS-Pemrograman-web-2.git
git add .
git commit -m "init: inisialisasi struktur awal project laravel"
```

## Commit 2: Tampilan UI

### Tujuan

Menampilkan halaman UI kasir pada route `/` menggunakan Blade dan Bootstrap 5 melalui CDN. Tahap ini hanya membuat tampilan; controller dan logika transaksi belum dibuat.

### File yang dibuat atau diubah

- `routes/web.php`: route GET `/` menampilkan view `kasir`.
- `resources/views/kasir.blade.php`: form barang, form pembayaran, tabel keranjang kosong, ringkasan Rp0, dan tombol reset.
- `docs/proses-pengerjaan.md`: catatan semua commit beserta isi lengkap file kode tahap UI.

### Proses

1. Memastikan route GET `/` mengarah ke view kasir.
2. Membuat tampilan berbahasa Indonesia dengan kelas Bootstrap 5 dan CDN resmi versi 5.3.9.
3. Menambahkan form tambah barang dan form pembayaran, masing-masing dengan `@csrf`.
4. Menampilkan keranjang kosong dan ringkasan awal dengan subtotal, diskon, biaya admin, serta total Rp0.
5. Menggunakan tombol Reset yang belum terhubung ke logika transaksi.
6. Menyusun harga dan jumlah barang, serta status member dan metode bayar, berdampingan pada layar lebar dan bertumpuk pada layar sempit.

### Keputusan tampilan

- Arah yang dipilih: `achromatic-ledger`, seed `701250003`. Tombol utama memakai warna netral gelap, sedangkan angka transaksi tetap hitam.
- Wajah produk: nota transaksi. Elemen utama yang khas adalah tabel keranjang dan ringkasan pembayaran yang menunjukkan nilai transaksi berjalan.
- Sidebar tidak digunakan karena spesifikasi tahap ini hanya memiliki satu halaman dan belum menyediakan tujuan navigasi lain.
- Tidak ada chart karena UI tahap ini belum memiliki data penjualan historis. Tidak ada barang contoh; keranjang dan nilainya dimulai dari keadaan kosong/Rp0.

### Bagian Bootstrap yang digunakan

- CSS Bootstrap 5.3.9 dari jsDelivr; tidak menggunakan stylesheet atau JavaScript tambahan.
- Layout: `container`, `row`, `col-lg-4`, `col-lg-8`, `col-sm-6`, `g-3`, `g-4`, `align-items-start`, `bg-body-tertiary`.
- Panel dan jarak: `card`, `card-body`, `card-title`, `border-0`, `mb-0`, `mb-1`, `mb-3`, `mb-4`, `mt-3`, `py-4`, `pb-5`, `px-3`.
- Form: `form-label`, `form-control`, `form-select`, `mb-3`.
- Tombol: `btn`, `btn-dark`, `btn-outline-secondary`, `w-100`.
- Tabel: `table`, `table-responsive`, `align-middle`, `text-end`, `text-center`.
- Teks dan ringkasan: `h4`, `h5`, `text-body-secondary`, `fw-normal`, `fw-semibold`, `fs-5`, `text-nowrap`, `border-top`, `pt-3`, `d-flex`, `justify-content-between`, `justify-content-end`, `gap-3`, `row`, `col-7`, `col-5`.
- Pesan: `alert`, `alert-danger`, `alert-success`.
- Untuk mengulang tampilan, gunakan CDN dan integrity di file Blade, lalu susun elemen dengan kelas di atas; seluruh styling berasal dari Bootstrap.

### Isi lengkap `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('kasir');
});
```

### Isi lengkap `resources/views/kasir.blade.php`

```blade
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Kasir Minimarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
</head>
<body class="bg-body-tertiary">
    <header class="container px-3 py-4">
        <h1 class="h4 mb-1">Sistem Kasir Minimarket</h1>
        <p class="mb-0 text-body-secondary">M Haikal As Sayuti · 701250003</p>
    </header>

    <main class="container px-3 pb-5">
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        <div class="row g-4 align-items-start">
            <div class="col-lg-4">
                <section class="card border-0 mb-4" aria-labelledby="judul-tambah-barang">
                    <div class="card-body">
                        <h2 class="h5 card-title" id="judul-tambah-barang">Tambah Barang</h2>
                        <form action="/tambah" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama_barang" class="form-label">Nama barang</label>
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" maxlength="50" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="harga" class="form-label">Harga satuan</label>
                                    <input type="number" class="form-control" id="harga" name="harga" min="1" step="1" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" step="1" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 mt-3">Tambah ke keranjang</button>
                        </form>
                    </div>
                </section>

                <section class="card border-0" aria-labelledby="judul-pembayaran">
                    <div class="card-body">
                        <h2 class="h5 card-title" id="judul-pembayaran">Pengaturan Pembayaran</h2>
                        <form action="/pembayaran" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="status_member" class="form-label">Status member</label>
                                    <select class="form-select" id="status_member" name="status_member">
                                        <option value="non-member" selected>Non-member</option>
                                        <option value="member">Member</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="metode_bayar" class="form-label">Metode bayar</label>
                                    <select class="form-select" id="metode_bayar" name="metode_bayar">
                                        <option value="tunai" selected>Tunai</option>
                                        <option value="debit">Debit</option>
                                        <option value="qris">QRIS</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-outline-secondary w-100 mt-3">Simpan pembayaran</button>
                        </form>
                    </div>
                </section>
            </div>

            <div class="col-lg-8">
                <section class="card border-0 mb-4" aria-labelledby="judul-keranjang">
                    <div class="card-body">
                        <h2 class="h5 card-title" id="judul-keranjang">Keranjang Belanja</h2>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Nama Barang</th>
                                        <th scope="col" class="text-end">Harga</th>
                                        <th scope="col" class="text-end">Jumlah</th>
                                        <th scope="col" class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center text-body-secondary py-4">Belum ada barang</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section class="card border-0" aria-labelledby="judul-ringkasan">
                    <div class="card-body">
                        <h2 class="h5 card-title" id="judul-ringkasan">Ringkasan Pembayaran</h2>
                        <dl class="row mb-3">
                            <dt class="col-7 fw-normal">Subtotal</dt>
                            <dd class="col-5 text-end">Rp{{ number_format(0, 0, ',', '.') }}</dd>
                            <dt class="col-7 fw-normal">Status</dt>
                            <dd class="col-5 text-end">Non-member</dd>
                            <dt class="col-7 fw-normal">Diskon</dt>
                            <dd class="col-5 text-end">Rp{{ number_format(0, 0, ',', '.') }}</dd>
                            <dt class="col-7 fw-normal">Metode Bayar</dt>
                            <dd class="col-5 text-end">Tunai</dd>
                            <dt class="col-7 fw-normal">Biaya Admin</dt>
                            <dd class="col-5 text-end">Rp{{ number_format(0, 0, ',', '.') }}</dd>
                        </dl>
                        <div class="border-top pt-3 d-flex align-items-center justify-content-between gap-3">
                            <span class="fw-semibold">Total Bayar</span>
                            <span class="fs-5 fw-semibold text-nowrap">Rp{{ number_format(0, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <button type="button" class="btn btn-outline-secondary">Reset transaksi</button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
```

### Alur sederhana

Pengunjung membuka `/`, lalu `routes/web.php` menampilkan `kasir.blade.php`. View menyediakan form untuk barang dan pembayaran, tabel kosong, dan ringkasan awal. Tombol belum mengubah transaksi karena route POST dan controller akan dibuat pada tahap logika.

### Cara mengetes

Dari folder project, jalankan:

```powershell
php artisan test
php artisan serve
```

Buka `http://127.0.0.1:8000/`. Pastikan judul, kedua form, tabel “Belum ada barang”, dan semua nilai Rp0 tampil. Test Laravel terakhir pada tahap ini lulus: 2 test dan 2 assertion.

Pemeriksaan juga mengonfirmasi tidak ada `<style>`, atribut `style`, Tailwind, atau Vite pada view, dan kedua form memiliki `@csrf`. Linter desain tidak mengenali file `.blade.php`; hasil itu tidak digunakan sebagai kelulusan linter.

Inspector responsif mengukur halaman pada 1440, 768, dan 390 piksel: 0 FAIL dan 2 WARN. Screenshot dari ketiga ukuran sudah diperiksa. Peringatan menyangkut perbedaan tinggi alami kolom sebesar 57px dan ruang kosong di bawah konten pada viewport desktop; tidak ditambah konten pengisi karena belum ada data transaksi dan tahap ini dibatasi pada UI yang diminta.

### Perintah Git untuk tahap ini

Commit 2 dibuat dengan pesan berikut:

```powershell
git add routes/web.php resources/views/kasir.blade.php docs/proses-pengerjaan.md
git diff --cached --check
git commit -m "feat(ui): membuat form input dan tabel kasir dengan bootstrap"
```

### Pertanyaan latihan

1. Apa fungsi `@csrf` pada form?
2. Mengapa data Blade ditampilkan dengan `{{ }}`?
3. Mengapa route `/` hanya menampilkan view pada tahap UI ini?

## Commit 3: Kerangka Class OOP

### Tujuan

Membuat class `KasirService` dengan property private serta getter dan setter. Logika transaksi belum ditambahkan pada tahap ini.

### File yang dibuat

- `app/Services/KasirService.php`: class service untuk menyimpan daftar belanja, status member, dan metode bayar.
- `docs/proses-pengerjaan.md`: catatan proses untuk seluruh commit disimpan di file ini.

### Proses

1. Membuat namespace `App\Services` agar class sesuai dengan autoload PSR-4 project.
2. Membuat tiga property private dengan tipe dan nilai awal sesuai rencana.
3. Membuat getter dan setter bertipe untuk setiap property.
4. Tidak menambahkan perhitungan atau validasi transaksi; hal tersebut menjadi bagian Commit 4.

### Isi lengkap `app/Services/KasirService.php`

```php
<?php

namespace App\Services;

class KasirService
{
    private array $daftarBelanja = [];

    private string $statusMember = 'non-member';

    private string $metodeBayar = 'tunai';

    public function getDaftarBelanja(): array
    {
        return $this->daftarBelanja;
    }

    public function setDaftarBelanja(array $daftarBelanja): void
    {
        $this->daftarBelanja = $daftarBelanja;
    }

    public function getStatusMember(): string
    {
        return $this->statusMember;
    }

    public function setStatusMember(string $statusMember): void
    {
        $this->statusMember = $statusMember;
    }

    public function getMetodeBayar(): string
    {
        return $this->metodeBayar;
    }

    public function setMetodeBayar(string $metodeBayar): void
    {
        $this->metodeBayar = $metodeBayar;
    }
}
```

### Alur sederhana

Class menyimpan data transaksi di property private sehingga kode luar tidak mengakses property secara langsung. Getter membaca nilainya dan setter mengubah nilainya. Perhitungan akan ditambahkan pada tahap berikutnya.

### Cara mengetes

Dari folder project, jalankan:

```powershell
php -l app/Services/KasirService.php
php artisan test
```

`php -l` memastikan sintaks file valid. Test Laravel memastikan perubahan tidak merusak test yang sudah tersedia.

### Perintah Git untuk tahap ini

```powershell
git add app/Services/KasirService.php docs/proses-pengerjaan.md
git diff --cached --check
git commit -m "feat(oop): membuat kerangka class KasirService dan encapsulation"
```

### Pertanyaan latihan

1. Apa tujuan property `private` pada class?
2. Apa perbedaan tugas getter dan setter?
3. Mengapa `daftarBelanja` bertipe `array`, sedangkan `statusMember` bertipe `string`?
