<?php

require_once __DIR__ . '/AlatCamping.php';
require_once __DIR__ . '/MencatatAktivitas.php';

class SleepingBag extends AlatCamping
{
    use MencatatAktivitas;

    private string $bahan;

    public function __construct($nama, $hargaPerHari, $stok, $bahan)
    {
        parent::__construct($nama, $hargaPerHari, $stok);

        $this->bahan = $bahan;

        $this->catatAktivitas("Objek sleeping bag dibuat.");
    }

    public function getJenis()
    {
        return "Sleeping bag berbahan " . $this->bahan;
    }

    public function kurangiStok($jumlah)
    {
        $hasil = parent::kurangiStok($jumlah);

        if ($hasil) {
            $this->catatAktivitas("Stok sleeping bag dikurangi sebanyak " . $jumlah);
        }

        return $hasil;
    }
}