
<?php

abstract class AlatCamping
{
    protected $nama;
    private $hargaPerHari, $stok;

    public function __construct($nama, $harga, $stok)
    {
        $this->nama = $nama;
        $this->hargaPerHari = $harga;
        $this->stok = $stok;
    }

    public function getNama() { return $this->nama; }
    public function getHargaPerHari() { return $this->hargaPerHari; }
    public function getStok() { return $this->stok; }

    public function kurangiStok($jumlah)
    {
        if ($jumlah <= 0 || $jumlah > $this->stok) {
            return false;
        }

        $this->stok -= $jumlah;
        return true;
    }

    abstract public function getJenis();
}
