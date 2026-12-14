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
