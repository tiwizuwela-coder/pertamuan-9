<?php

require_once 'classes/Tenda.php';
require_once 'classes/SleepingBag.php';

$tenda1 = new Tenda("Tenda Dome", 50000, 5, 4);
$tenda1->catatAktivitas("Tenda digunakan untuk penyewaan.");
$tenda1->kurangiStok(1);

$tenda2 = new Tenda("Tenda Family", 85000, 3, 6);

$sleepingBag1 = new SleepingBag("Sleeping Bag Polar", 20000, 10, "Polar");
$sleepingBag1->kurangiStok(2);

echo "<h2>RIWAYAT TENDA 1</h2>";
$tenda1->tampilkanRiwayatAktivitas();

echo "<h2>RIWAYAT TENDA 2</h2>";
$tenda2->tampilkanRiwayatAktivitas();

echo "<h2>RIWAYAT SLEEPING BAG</h2>";
$sleepingBag1->tampilkanRiwayatAktivitas();