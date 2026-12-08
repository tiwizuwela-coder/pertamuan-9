<?php

trait MencatatAktivitas
{
    private array $riwayatAktivitas = [];

    public function catatAktivitas($aktivitas)
    {
        $this->riwayatAktivitas[] = $aktivitas;
    }

    public function tampilkanRiwayatAktivitas()
    {
       echo "<h4>Riwayat Aktivitas</h4>";

        if (empty($this->riwayatAktivitas)) {
            echo "Belum ada aktivitas.";
            return;
        }

        foreach ($this->riwayatAktivitas as $aktivitas) {
            echo "- " . htmlspecialchars($aktivitas) . "<br>";
        }
    }
}