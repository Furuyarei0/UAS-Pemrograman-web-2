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
