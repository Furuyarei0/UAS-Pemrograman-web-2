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
