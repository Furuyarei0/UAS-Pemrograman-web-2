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
