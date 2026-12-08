<?php

require_once __DIR__ . '/AlatCamping.php';
require_once __DIR__ . '/MencatatAktivitas.php';

class Tenda extends AlatCamping
{
    use MencatatAktivitas;

    private int $kapasitasOrang;

    public function __construct($nama, $hargaPerHari, $stok, $kapasitasOrang)
    {
        parent::__construct($nama, $hargaPerHari, $stok);

        $this->kapasitasOrang = $kapasitasOrang;

        $this->catatAktivitas("Objek tenda dibuat.");
    }

    public function getJenis()
    {
        return "Tenda untuk " . $this->kapasitasOrang . " orang";
    }

    public function kurangiStok($jumlah)
    {
        $hasil = parent::kurangiStok($jumlah);

        if ($hasil) {
            $this->catatAktivitas("Stok tenda dikurangi sebanyak " . $jumlah);
        }

        return $hasil;
    }
}