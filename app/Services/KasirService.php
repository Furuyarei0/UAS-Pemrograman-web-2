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
