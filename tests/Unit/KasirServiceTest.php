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
