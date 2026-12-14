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

## Commit 4: Logika, Validasi, dan Perulangan

### Tujuan

Menghubungkan form dengan `KasirController` dan `KasirService`, menghitung harga transaksi sesuai aturan, memvalidasi input dengan `if`, serta menyimpan transaksi di session tanpa membuat tabel database.

### File yang dibuat atau diubah

- `app/Services/KasirService.php`: menambahkan barang, menghitung subtotal, diskon, biaya admin, dan total.
- `app/Http/Controllers/KasirController.php`: memvalidasi form, membuat object service dari session, menyimpan session, dan mereset transaksi.
- `routes/web.php`: mengarahkan empat route kasir ke controller.
- `resources/views/kasir.blade.php`: menampilkan data keranjang, ringkasan dinamis, isian lama yang aman, dan form reset.
- `tests/Unit/KasirServiceTest.php`: menguji aturan perhitungan dan batas diskon.
- `tests/Feature/KasirFlowTest.php`: menguji alur HTTP, validasi, session, tampilan, dan reset.
- `docs/proses-pengerjaan.md`: catatan proses untuk semua commit, termasuk isi file tahap ini.

### Proses

1. Memakai `foreach` untuk menjumlahkan harga setiap barang dikalikan jumlahnya.
2. Menghitung diskon dengan `if-elseif-else` sesuai status member dan batas subtotal; hasil dibulatkan dengan `round()`.
3. Menghitung biaya administrasi memakai `switch`: tunai Rp0, debit Rp2.500, dan QRIS sebesar 0,7% dari subtotal setelah diskon.
4. Membuat controller yang memvalidasi nama, harga, jumlah, status member, dan metode bayar dengan kondisi `if`. Harga/jumlah harus integer positif; input salah dikembalikan ke halaman bersama isian lama dan pesan error.
5. Mengambil dan menyimpan daftar barang serta pilihan pembayaran lewat session.
6. Menghubungkan route GET `/` serta POST `/tambah`, `/pembayaran`, dan `/reset`.
7. Menghubungkan view ke data controller menggunakan `@foreach`; seluruh data dinamis tetap di-escape dengan `{{ }}`.
8. Menguji skenario perhitungan utama, batas diskon, validasi, persistence session, pembayaran, dan reset tanpa database.

### Hasil perhitungan data contoh

Untuk Beras Rp75.000 × 1 dan Minyak Rp20.000 × 2, subtotalnya Rp115.000. Sebagai member dengan QRIS, diskon Rp11.500, biaya admin Rp725, dan total Rp104.225.

Daftar kelas Bootstrap dari Commit 2 tetap digunakan. Tahap ini tidak menambah CSS, JavaScript, dependency, atau database.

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

    public function tambahBarang(string $nama, int $harga, int $jumlah): void
    {
        $this->daftarBelanja[] = [
            'nama' => $nama,
            'harga' => $harga,
            'jumlah' => $jumlah,
        ];
    }

    public function hitungSubtotal(): int
    {
        $subtotal = 0;

        foreach ($this->daftarBelanja as $barang) {
            $subtotal += $barang['harga'] * $barang['jumlah'];
        }

        return $subtotal;
    }

    public function hitungDiskon(): int
    {
        $subtotal = $this->hitungSubtotal();

        if ($this->statusMember === 'member' && $subtotal >= 100000) {
            return (int) round($subtotal * 0.10);
        } elseif ($this->statusMember === 'member') {
            return (int) round($subtotal * 0.05);
        } elseif ($this->statusMember === 'non-member' && $subtotal >= 200000) {
            return (int) round($subtotal * 0.03);
        } else {
            return 0;
        }
    }

    public function hitungBiayaAdmin(): int
    {
        if ($this->daftarBelanja === []) {
            return 0;
        }

        switch ($this->metodeBayar) {
            case 'tunai':
                return 0;
            case 'debit':
                return 2500;
            case 'qris':
                return (int) round(($this->hitungSubtotal() - $this->hitungDiskon()) * 0.007);
            default:
                throw new \InvalidArgumentException('Metode pembayaran tidak valid.');
        }
    }

    public function hitungTotal(): int
    {
        return $this->hitungSubtotal() - $this->hitungDiskon() + $this->hitungBiayaAdmin();
    }
}
```

### Isi lengkap `app/Http/Controllers/KasirController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Services\KasirService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KasirController extends Controller
{
    public function index(Request $request): View
    {
        $kasir = $this->buatKasirDariSession($request);

        return view('kasir', [
            'daftarBelanja' => $kasir->getDaftarBelanja(),
            'statusMember' => $kasir->getStatusMember(),
            'metodeBayar' => $kasir->getMetodeBayar(),
            'subtotal' => $kasir->hitungSubtotal(),
            'diskon' => $kasir->hitungDiskon(),
            'biayaAdmin' => $kasir->hitungBiayaAdmin(),
            'total' => $kasir->hitungTotal(),
        ]);
    }

    public function tambah(Request $request): RedirectResponse
    {
        $namaBarang = $request->input('nama_barang');

        if (! is_string($namaBarang) || trim($namaBarang) === '' || mb_strlen(trim($namaBarang)) > 50) {
            return redirect('/')
                ->with('error', 'Nama barang wajib diisi dan maksimal 50 karakter.')
                ->withInput();
        }

        $harga = $this->integerPositif($request->input('harga'));

        if ($harga === null) {
            return redirect('/')
                ->with('error', 'Harga harus berupa bilangan bulat lebih dari 0.')
                ->withInput();
        }

        $jumlah = $this->integerPositif($request->input('jumlah'));

        if ($jumlah === null) {
            return redirect('/')
                ->with('error', 'Jumlah harus berupa bilangan bulat minimal 1.')
                ->withInput();
        }

        $kasir = $this->buatKasirDariSession($request);
        $kasir->tambahBarang(trim($namaBarang), $harga, $jumlah);
        $this->simpanKasirKeSession($request, $kasir);

        return redirect('/')->with('success', 'Barang berhasil ditambahkan ke keranjang.');
    }

    public function pembayaran(Request $request): RedirectResponse
    {
        $statusMember = $request->input('status_member');
        $metodeBayar = $request->input('metode_bayar');

        if (
            ! in_array($statusMember, ['member', 'non-member'], true)
            || ! in_array($metodeBayar, ['tunai', 'debit', 'qris'], true)
        ) {
            return redirect('/')
                ->with('error', 'Status member atau metode pembayaran tidak valid.')
                ->withInput();
        }

        $kasir = $this->buatKasirDariSession($request);
        $kasir->setStatusMember($statusMember);
        $kasir->setMetodeBayar($metodeBayar);
        $this->simpanKasirKeSession($request, $kasir);

        return redirect('/')->with('success', 'Pengaturan pembayaran berhasil disimpan.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->session()->forget([
            'daftar_belanja',
            'status_member',
            'metode_bayar',
        ]);

        return redirect('/')->with('success', 'Transaksi berhasil direset.');
    }

    private function buatKasirDariSession(Request $request): KasirService
    {
        $kasir = new KasirService();
        $kasir->setDaftarBelanja($request->session()->get('daftar_belanja', []));
        $kasir->setStatusMember($request->session()->get('status_member', 'non-member'));
        $kasir->setMetodeBayar($request->session()->get('metode_bayar', 'tunai'));

        return $kasir;
    }

    private function simpanKasirKeSession(Request $request, KasirService $kasir): void
    {
        $request->session()->put('daftar_belanja', $kasir->getDaftarBelanja());
        $request->session()->put('status_member', $kasir->getStatusMember());
        $request->session()->put('metode_bayar', $kasir->getMetodeBayar());
    }

    private function integerPositif(mixed $nilai): ?int
    {
        if (! is_string($nilai) && ! is_int($nilai)) {
            return null;
        }

        $nilai = trim((string) $nilai);

        if (preg_match('/\A\d+\z/', $nilai) !== 1) {
            return null;
        }

        $nilai = ltrim($nilai, '0');

        if ($nilai === '') {
            return null;
        }

        $integer = filter_var($nilai, FILTER_VALIDATE_INT);

        return $integer === false ? null : $integer;
    }
}
```

### Isi lengkap `routes/web.php`

```php
<?php

use App\Http\Controllers\KasirController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KasirController::class, 'index']);
Route::post('/tambah', [KasirController::class, 'tambah']);
Route::post('/pembayaran', [KasirController::class, 'pembayaran']);
Route::post('/reset', [KasirController::class, 'reset']);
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
                                <input type="text" class="form-control" id="nama_barang" name="nama_barang" maxlength="50" value="{{ is_scalar(old('nama_barang')) ? old('nama_barang') : '' }}" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="harga" class="form-label">Harga satuan</label>
                                    <input type="number" class="form-control" id="harga" name="harga" min="1" step="1" value="{{ is_scalar(old('harga')) ? old('harga') : '' }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" step="1" value="{{ is_scalar(old('jumlah')) ? old('jumlah') : '' }}" required>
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
                                        <option value="non-member" {{ old('status_member', $statusMember) === 'non-member' ? 'selected' : '' }}>Non-member</option>
                                        <option value="member" {{ old('status_member', $statusMember) === 'member' ? 'selected' : '' }}>Member</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="metode_bayar" class="form-label">Metode bayar</label>
                                    <select class="form-select" id="metode_bayar" name="metode_bayar">
                                        <option value="tunai" {{ old('metode_bayar', $metodeBayar) === 'tunai' ? 'selected' : '' }}>Tunai</option>
                                        <option value="debit" {{ old('metode_bayar', $metodeBayar) === 'debit' ? 'selected' : '' }}>Debit</option>
                                        <option value="qris" {{ old('metode_bayar', $metodeBayar) === 'qris' ? 'selected' : '' }}>QRIS</option>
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
                                    @if (count($daftarBelanja) > 0)
                                        @foreach ($daftarBelanja as $index => $barang)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $barang['nama'] }}</td>
                                                <td class="text-end">Rp{{ number_format($barang['harga'], 0, ',', '.') }}</td>
                                                <td class="text-end">{{ $barang['jumlah'] }}</td>
                                                <td class="text-end">Rp{{ number_format($barang['harga'] * $barang['jumlah'], 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="5" class="text-center text-body-secondary py-4">Belum ada barang</td>
                                        </tr>
                                    @endif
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
                            <dd class="col-5 text-end">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
                            <dt class="col-7 fw-normal">Status</dt>
                            <dd class="col-5 text-end">{{ $statusMember === 'member' ? 'Member' : 'Non-member' }}</dd>
                            <dt class="col-7 fw-normal">Diskon</dt>
                            <dd class="col-5 text-end">Rp{{ number_format($diskon, 0, ',', '.') }}</dd>
                            <dt class="col-7 fw-normal">Metode Bayar</dt>
                            <dd class="col-5 text-end">{{ $metodeBayar === 'qris' ? 'QRIS' : ucfirst($metodeBayar) }}</dd>
                            <dt class="col-7 fw-normal">Biaya Admin</dt>
                            <dd class="col-5 text-end">Rp{{ number_format($biayaAdmin, 0, ',', '.') }}</dd>
                        </dl>
                        <div class="border-top pt-3 d-flex align-items-center justify-content-between gap-3">
                            <span class="fw-semibold">Total Bayar</span>
                            <span class="fs-5 fw-semibold text-nowrap">Rp{{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <form action="/reset" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-secondary">Reset transaksi</button>
                            </form>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
```

### Isi lengkap `tests/Unit/KasirServiceTest.php`

```php
<?php

namespace Tests\Unit;

use App\Services\KasirService;
use PHPUnit\Framework\TestCase;

class KasirServiceTest extends TestCase
{
    public function test_it_calculates_subtotal_discount_qris_fee_and_total(): void
    {
        $kasir = new KasirService();
        $kasir->tambahBarang('Beras', 75000, 1);
        $kasir->tambahBarang('Minyak', 20000, 2);
        $kasir->setStatusMember('member');
        $kasir->setMetodeBayar('qris');

        $this->assertSame(115000, $kasir->hitungSubtotal());
        $this->assertSame(11500, $kasir->hitungDiskon());
        $this->assertSame(725, $kasir->hitungBiayaAdmin());
        $this->assertSame(104225, $kasir->hitungTotal());
    }

    public function test_it_applies_discount_rates_at_their_thresholds(): void
    {
        $cases = [
            ['member', 99999, 5000],
            ['member', 100000, 10000],
            ['non-member', 199999, 0],
            ['non-member', 200000, 6000],
        ];

        foreach ($cases as [$statusMember, $subtotal, $diskon]) {
            $kasir = new KasirService();
            $kasir->tambahBarang('Barang', $subtotal, 1);
            $kasir->setStatusMember($statusMember);

            $this->assertSame($diskon, $kasir->hitungDiskon());
        }
    }

    public function test_it_calculates_admin_fees_and_waives_them_for_an_empty_cart(): void
    {
        $kasir = new KasirService();

        foreach (['tunai', 'debit', 'qris'] as $metodeBayar) {
            $kasir->setMetodeBayar($metodeBayar);
            $this->assertSame(0, $kasir->hitungBiayaAdmin());
        }

        $kasir->tambahBarang('Barang', 200000, 1);
        $kasir->setStatusMember('member');

        $kasir->setMetodeBayar('tunai');
        $this->assertSame(0, $kasir->hitungBiayaAdmin());

        $kasir->setMetodeBayar('debit');
        $this->assertSame(2500, $kasir->hitungBiayaAdmin());

        $kasir->setMetodeBayar('qris');
        $this->assertSame(1260, $kasir->hitungBiayaAdmin());
    }
}
```

### Isi lengkap `tests/Feature/KasirFlowTest.php`

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class KasirFlowTest extends TestCase
{
    public function test_it_keeps_items_and_displays_the_calculated_payment(): void
    {
        $this->post('/tambah', [
            'nama_barang' => 'Beras',
            'harga' => '75000',
            'jumlah' => '1',
        ])->assertRedirect('/');

        $this->post('/tambah', [
            'nama_barang' => 'Minyak',
            'harga' => '20000',
            'jumlah' => '2',
        ])->assertRedirect('/');

        $this->post('/pembayaran', [
            'status_member' => 'member',
            'metode_bayar' => 'qris',
        ])->assertRedirect('/');

        $this->get('/')
            ->assertOk()
            ->assertSee('Beras')
            ->assertSee('Minyak')
            ->assertSee('Rp115.000')
            ->assertSee('Rp11.500')
            ->assertSee('QRIS')
            ->assertSee('Rp725')
            ->assertSee('Rp104.225');
    }

    public function test_it_rejects_invalid_item_input_and_preserves_safe_old_values(): void
    {
        $cases = [
            [
                ['nama_barang' => '', 'harga' => '75000', 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
            [
                ['nama_barang' => str_repeat('A', 51), 'harga' => '1', 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '0', 'jumlah' => '1'],
                'Harga harus berupa bilangan bulat lebih dari 0.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '1.5', 'jumlah' => '1'],
                'Harga harus berupa bilangan bulat lebih dari 0.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '1', 'jumlah' => '0'],
                'Jumlah harus berupa bilangan bulat minimal 1.',
            ],
            [
                ['nama_barang' => ['Beras'], 'harga' => ['75000'], 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
        ];

        foreach ($cases as [$input, $pesan]) {
            $this->post('/tambah', $input)
                ->assertRedirect('/')
                ->assertSessionHas('error', $pesan);

            $this->get('/')->assertOk()->assertSee('Belum ada barang');
        }
    }

    public function test_it_rejects_invalid_payment_choices_and_resets_the_session(): void
    {
        $this->post('/pembayaran', [
            'status_member' => 'unknown',
            'metode_bayar' => 'unknown',
        ])->assertRedirect('/')
            ->assertSessionHas('error', 'Status member atau metode pembayaran tidak valid.');

        $this->post('/tambah', [
            'nama_barang' => 'Beras',
            'harga' => '75000',
            'jumlah' => '1',
        ])->assertRedirect('/');

        $this->post('/pembayaran', [
            'status_member' => 'member',
            'metode_bayar' => 'debit',
        ])->assertRedirect('/')
            ->assertSessionHas('status_member', 'member')
            ->assertSessionHas('metode_bayar', 'debit');

        $this->post('/reset')
            ->assertRedirect('/')
            ->assertSessionMissing('daftar_belanja')
            ->assertSessionMissing('status_member')
            ->assertSessionMissing('metode_bayar');

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada barang')
            ->assertSee('Non-member')
            ->assertSee('Tunai');
    }
}
```

### Alur sederhana

Form mengirim data ke route POST. Controller memeriksa input; jika valid, ia membuat `KasirService` dari session, memperbarui transaksi, lalu menyimpan nilainya kembali ke session. Route GET membaca session dan mengirim hasil perhitungan ke Blade. Tombol reset menghapus tiga data kasir dari session.

### Cara mengetes

Dari folder project, jalankan:

```powershell
php artisan test
php artisan route:list
php -l app/Services/KasirService.php
php -l app/Http/Controllers/KasirController.php
```

Hasil Commit 4: **8 test dan 78 assertion lulus**. Daftar route menampilkan GET `/` dan POST `/tambah`, `/pembayaran`, serta `/reset`.

### Perintah Git untuk tahap ini

```powershell
git add app/Services/KasirService.php app/Http/Controllers/KasirController.php routes/web.php resources/views/kasir.blade.php tests/Unit/KasirServiceTest.php tests/Feature/KasirFlowTest.php docs/proses-pengerjaan.md
git diff --cached --check
git commit -m "feat(logic): implementasi validasi, diskon if-else, switch-case, dan loop foreach"
```

### Pertanyaan latihan

1. Bagaimana `KasirService` menentukan nilai diskon untuk member?
2. Mengapa controller mengambil dan menyimpan data transaksi di session?
3. Apa yang dibersihkan oleh route reset?

## Commit 5: Pengujian dan Finalisasi

### Tujuan

Menjalankan skenario penerimaan dari rencana, memastikan hasil perhitungan dan validasi, serta memastikan session tidak menggandakan barang saat halaman dibuka ulang.

### File yang diubah

- `tests/Feature/KasirFlowTest.php`: melengkapi pengujian skenario transaksi, refresh, validasi, dan reset.
- `docs/proses-pengerjaan.md`: mencatat hasil finalisasi dan isi lengkap file test terbaru.

### Skenario yang diuji

1. Form kosong ditolak dan keranjang tetap kosong.
2. Harga 0 dan jumlah -1 ditolak.
3. Non-member tunai: diskon Rp0 dan total Rp115.000.
4. Member tunai: diskon Rp11.500 dan total Rp103.500.
5. Member debit: biaya admin Rp2.500 dan total Rp106.000.
6. Member QRIS: biaya admin Rp725 dan total Rp104.225.
7. Membuka halaman kembali tidak menggandakan barang dan session tetap menyimpan dua item.
8. Reset menghapus data keranjang dan mengembalikan ringkasan ke Rp0.

### Isi lengkap `tests/Feature/KasirFlowTest.php`

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class KasirFlowTest extends TestCase
{
    public function test_it_keeps_items_and_displays_the_calculated_payment(): void
    {
        $this->post('/tambah', [
            'nama_barang' => 'Beras',
            'harga' => '75000',
            'jumlah' => '1',
        ])->assertRedirect('/');

        $this->post('/tambah', [
            'nama_barang' => 'Minyak',
            'harga' => '20000',
            'jumlah' => '2',
        ])->assertRedirect('/');

        $this->post('/pembayaran', [
            'status_member' => 'member',
            'metode_bayar' => 'qris',
        ])->assertRedirect('/');

        $page = $this->get('/')
            ->assertOk()
            ->assertSee('Beras')
            ->assertSee('Minyak')
            ->assertSee('Rp115.000')
            ->assertSee('Rp11.500')
            ->assertSee('QRIS')
            ->assertSee('Rp725')
            ->assertSee('Rp104.225');

        $refreshedPage = $this->get('/')
            ->assertOk()
            ->assertSee('Rp104.225')
            ->assertSessionHas('daftar_belanja', [
                ['nama' => 'Beras', 'harga' => 75000, 'jumlah' => 1],
                ['nama' => 'Minyak', 'harga' => 20000, 'jumlah' => 2],
            ]);

        $this->assertSame(1, substr_count((string) $page->getContent(), 'Beras'));
        $this->assertSame(1, substr_count((string) $refreshedPage->getContent(), 'Beras'));
    }

    public function test_it_displays_the_expected_totals_for_each_payment_scenario(): void
    {
        $cases = [
            ['non-member', 'tunai', 'Rp0', 'Rp0', 'Rp115.000'],
            ['member', 'tunai', 'Rp11.500', 'Rp0', 'Rp103.500'],
            ['member', 'debit', 'Rp11.500', 'Rp2.500', 'Rp106.000'],
            ['member', 'qris', 'Rp11.500', 'Rp725', 'Rp104.225'],
        ];

        foreach ($cases as [$statusMember, $metodeBayar, $diskon, $biayaAdmin, $total]) {
            $this->post('/reset');

            $this->post('/tambah', [
                'nama_barang' => 'Beras',
                'harga' => '75000',
                'jumlah' => '1',
            ]);

            $this->post('/tambah', [
                'nama_barang' => 'Minyak',
                'harga' => '20000',
                'jumlah' => '2',
            ]);

            $this->post('/pembayaran', [
                'status_member' => $statusMember,
                'metode_bayar' => $metodeBayar,
            ]);

            $this->get('/')
                ->assertOk()
                ->assertSee('Rp115.000')
                ->assertSee($diskon)
                ->assertSee($biayaAdmin)
                ->assertSee($total);
        }
    }

    public function test_it_rejects_invalid_item_input_and_preserves_safe_old_values(): void
    {
        $cases = [
            [
                ['nama_barang' => '', 'harga' => '75000', 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
            [
                ['nama_barang' => str_repeat('A', 51), 'harga' => '1', 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '0', 'jumlah' => '1'],
                'Harga harus berupa bilangan bulat lebih dari 0.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '1.5', 'jumlah' => '1'],
                'Harga harus berupa bilangan bulat lebih dari 0.',
            ],
            [
                ['nama_barang' => 'Beras', 'harga' => '1', 'jumlah' => '-1'],
                'Jumlah harus berupa bilangan bulat minimal 1.',
            ],
            [
                ['nama_barang' => ['Beras'], 'harga' => ['75000'], 'jumlah' => '1'],
                'Nama barang wajib diisi dan maksimal 50 karakter.',
            ],
        ];

        foreach ($cases as [$input, $pesan]) {
            $this->post('/tambah', $input)
                ->assertRedirect('/')
                ->assertSessionHas('error', $pesan);

            $this->get('/')->assertOk()->assertSee('Belum ada barang');
        }
    }

    public function test_it_rejects_invalid_payment_choices_and_resets_the_session(): void
    {
        $this->post('/pembayaran', [
            'status_member' => 'unknown',
            'metode_bayar' => 'unknown',
        ])->assertRedirect('/')
            ->assertSessionHas('error', 'Status member atau metode pembayaran tidak valid.');

        $this->post('/tambah', [
            'nama_barang' => 'Beras',
            'harga' => '75000',
            'jumlah' => '1',
        ])->assertRedirect('/');

        $this->post('/pembayaran', [
            'status_member' => 'member',
            'metode_bayar' => 'debit',
        ])->assertRedirect('/')
            ->assertSessionHas('status_member', 'member')
            ->assertSessionHas('metode_bayar', 'debit');

        $this->post('/reset')
            ->assertRedirect('/')
            ->assertSessionMissing('daftar_belanja')
            ->assertSessionMissing('status_member')
            ->assertSessionMissing('metode_bayar');

        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada barang')
            ->assertSee('Non-member')
            ->assertSee('Tunai')
            ->assertSee('Rp0');
    }
}
```

### Cara mengetes

Dari folder project, jalankan:

```powershell
php artisan test
```

Hasil final: **9 test lulus, 104 assertion**. Seluruh skenario penerimaan di bagian 6 sudah dicakup oleh unit dan feature tests.

### Perintah Git untuk tahap ini

```powershell
git add tests/Feature/KasirFlowTest.php docs/proses-pengerjaan.md
git diff --cached --check
git commit -m "fix: finalisasi validasi kasir dan perapihan tampilan output"
git push -u origin main
```

Commit ini hanya berisi perluasan pengujian dan pembaruan dokumentasi karena seluruh skenario berjalan sesuai harapan; tidak diperlukan perubahan aplikasi tambahan.

### Pertanyaan latihan

1. Bagaimana test memastikan refresh tidak menambah barang duplikat?
2. Bagaimana hasil pembayaran QRIS dihitung setelah diskon?
3. Apa yang terjadi pada session setelah transaksi di-reset?
